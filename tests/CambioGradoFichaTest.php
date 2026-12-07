<?php

use App\CajaSesiones;
use App\Cajas;
use App\Cargos;
use App\CicloGradoCargos;
use App\CicloGrados;
use App\Ciclos;
use App\FichaInscripcionCargos;
use App\FichaInscripciones;
use App\Grados;
use App\ReciboDetalles;
use App\Recibos;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Junity\Hashids\Facades\Hashids;

/** Cambio de grado desde "Editar alumno inscrito" (POST ws/web/editarinscripcion). */
class CambioGradoFichaTest extends TestCase
{
    use DatabaseTransactions;

    const SECCION_A = 1;
    const NIVEL_DIVERSIFICADO = 5;
    const ENERO = 1;
    const FEBRERO = 2;
    const MARZO = 3;
    const CARGO_PENDIENTE = 0;
    const CARGO_PAGADO = 1;
    const CARGO_CAMBIO_DE_GRADO = 3;
    const FICHA_CAMBIO_DE_GRADO = 4;
    const RECIBO_ANULADO = 0;
    const RECIBO_VALIDO = 1;

    private $admin;
    private $sesionCaja;
    private $mensualidades = [];
    private $gradoDestino;
    private $ficha;
    private $cargosFicha = [];
    private $cargoInscripcion;

    public function setUp()
    {
        parent::setUp();

        $this->admin = factory(User::class)->create(['role' => 1]);
        $this->sesionCaja = $this->abrirCaja();
        $ciclo = Ciclos::forceCreate(['ciclo' => 2099]);
        $this->crearMensualidades();
        $gradoOrigen = $this->crearGrado($ciclo, 'Matutino');
        $this->gradoDestino = $this->crearGrado($ciclo, 'Fin de semana');
        $this->ficha = $this->inscribirEstudianteEn($gradoOrigen);
        $this->cargoInscripcion = $this->agregarCargoInscripcion();
    }

    public function testCambioDeGradoSinRecibosCreaFichaNuevaYBorraLosCargosPendientes()
    {
        $respuesta = $this->cambiarDeGrado();

        $respuesta->seeJson(['result' => true]);
        $this->assertEquals(self::FICHA_CAMBIO_DE_GRADO, $this->ficha->fresh()->estado);
        $this->assertEquals([self::ENERO, self::FEBRERO, self::MARZO], $this->mesesDeLaFichaNueva());
        $this->assertNull(FichaInscripcionCargos::find($this->cargoInscripcion->id));
    }

    public function testCambioDeGradoConReciboAnuladoConservaElCargoComoCambioDeGrado()
    {
        $this->registrarRecibo($this->cargoInscripcion, self::RECIBO_ANULADO);

        $respuesta = $this->cambiarDeGrado();

        $respuesta->seeJson(['result' => true]);
        $this->assertEquals(self::FICHA_CAMBIO_DE_GRADO, $this->ficha->fresh()->estado);
        $this->assertEquals(self::CARGO_CAMBIO_DE_GRADO, $this->cargoInscripcion->fresh()->estado);
    }

    public function testConMensualidadPagadaAnuladaYPendienteLaFichaNuevaCobraSoloLasQueSeDeben()
    {
        $this->pagar($this->cargosFicha[self::ENERO]);
        $this->registrarRecibo($this->cargosFicha[self::FEBRERO], self::RECIBO_ANULADO);

        $respuesta = $this->cambiarDeGrado();

        $respuesta->seeJson(['result' => true]);
        $this->assertEquals(self::CARGO_PAGADO, $this->cargosFicha[self::ENERO]->fresh()->estado);
        $this->assertEquals(self::CARGO_CAMBIO_DE_GRADO, $this->cargosFicha[self::FEBRERO]->fresh()->estado);
        $this->assertNull(FichaInscripcionCargos::find($this->cargosFicha[self::MARZO]->id));
        $this->assertEquals([self::FEBRERO, self::MARZO], $this->mesesDeLaFichaNueva());
    }

    private function cambiarDeGrado()
    {
        return $this->actingAs($this->admin)->post('ws/web/editarinscripcion', [
            'idficha' => Hashids::encode($this->ficha->id),
            'ciclo_grado_id' => $this->gradoDestino->id,
            'estado' => 1,
            'observaciones_edicion_ficha' => 'cambio de jornada',
        ]);
    }

    private function mesesDeLaFichaNueva()
    {
        $fichaNueva = FichaInscripciones::where('estudiante_id', $this->ficha->estudiante_id)
            ->where('ciclo_grado_id', $this->gradoDestino->id)
            ->firstOrFail();

        return FichaInscripcionCargos::with('cargo_grado.cargo')
            ->where('ficha_inscripcion_id', $fichaNueva->id)
            ->get()
            ->map(function ($cargo) {
                return $cargo->cargo_grado->cargo->mes_pago;
            })
            ->sort()->values()->all();
    }

    private function crearMensualidades()
    {
        foreach ([self::ENERO, self::FEBRERO, self::MARZO] as $mes) {
            $this->mensualidades[$mes] = Cargos::forceCreate(['descripcion' => "Mes $mes", 'mes_pago' => $mes, 'tipo_cargo' => 1]);
        }
    }

    private function crearGrado(Ciclos $ciclo, $jornada)
    {
        $grado = Grados::forceCreate(['nombre' => 'Sexto Perito', 'descripcion' => $jornada, 'nivel' => self::NIVEL_DIVERSIFICADO]);
        foreach ($this->mensualidades as $mensualidad) {
            CicloGradoCargos::forceCreate(['ciclo_id' => $ciclo->id, 'grado_id' => $grado->id, 'cargo_id' => $mensualidad->id, 'monto' => 200]);
        }

        return CicloGrados::forceCreate([
            'ciclo_id' => $ciclo->id,
            'grado_id' => $grado->id,
            'seccion_id' => self::SECCION_A,
            'cant_estudiantes' => 1,
        ]);
    }

    private function inscribirEstudianteEn(CicloGrados $grado)
    {
        $estudiante = factory(User::class)->create(['fecha_nacimiento' => '2008-01-01']);
        $ficha = FichaInscripciones::forceCreate([
            'estudiante_id' => $estudiante->id,
            'user_id' => $this->admin->id,
            'ciclo_grado_id' => $grado->id,
            'estado' => 1,
        ]);
        foreach (CicloGradoCargos::with('cargo')->where('grado_id', $grado->grado_id)->get() as $cargoDelGrado) {
            $this->cargosFicha[$cargoDelGrado->cargo->mes_pago] = FichaInscripcionCargos::forceCreate([
                'ficha_inscripcion_id' => $ficha->id,
                'ciclo_grado_cargo_id' => $cargoDelGrado->id,
                'monto' => 200,
                'estado' => self::CARGO_PENDIENTE,
            ]);
        }

        return $ficha;
    }

    private function agregarCargoInscripcion()
    {
        $inscripcion = Cargos::forceCreate(['descripcion' => 'Inscripción', 'mes_pago' => 1, 'tipo_cargo' => 2]);

        return FichaInscripcionCargos::forceCreate([
            'ficha_inscripcion_id' => $this->ficha->id,
            'cargo_id' => $inscripcion->id,
            'monto' => 295,
            'estado' => self::CARGO_PENDIENTE,
        ]);
    }

    private function abrirCaja()
    {
        $admin = $this->admin->id;
        Cajas::forceCreate(['user_id' => $admin, 'autorizado_por' => $admin, 'codigo' => 'PRUEBA', 'clave' => 'sin-uso']);

        return CajaSesiones::forceCreate(['caja_user_id' => $this->admin->id]);
    }

    private function pagar(FichaInscripcionCargos $cargo)
    {
        $cargo->update(['estado' => self::CARGO_PAGADO]);
        $this->registrarRecibo($cargo, self::RECIBO_VALIDO);
    }

    /** Un recibo anulado deja el cargo pendiente pero su detalle sigue apuntando al cargo. */
    private function registrarRecibo(FichaInscripcionCargos $cargo, $estadoRecibo)
    {
        $recibo = Recibos::forceCreate([
            'ficha_inscripcion_id' => $this->ficha->id,
            'caja_sesion_id' => $this->sesionCaja->id,
            'estado' => $estadoRecibo,
        ]);
        ReciboDetalles::forceCreate([
            'recibo_id' => $recibo->id,
            'ficha_inscripcion_cargo_id' => $cargo->id,
            'monto' => $cargo->monto,
        ]);
    }
}
