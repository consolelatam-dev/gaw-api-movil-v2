<?php

/** Lo que comparten las pruebas de notas y pagos: crear una familia inscrita y pedir como uno de ellos. */
trait FamiliaDePrueba
{
    private $secciones = [];

    protected function setUp()
    {
        parent::setUp();
        if (DB::connection()->getDatabaseName() !== 'gam_pruebas') {
            $this->fail('Estas pruebas solo corren en gam_pruebas. Usa backend/probar.sh');
        }
    }

    private function hermano($nombre)
    {
        $id = $this->crearPersona($nombre, 5);
        $this->inscribir($id, $this->anio());

        return $id;
    }

    /** @return array [id del encargado, id del alumno, id de la inscripción] */
    private function familia($nombre = 'Ana', $ciclo = null, $unidades = 4)
    {
        $alumno = $this->crearPersona($nombre, 5);
        $encargado = $this->crearPersona("Encargado de $nombre", 6);
        $ficha = $this->inscribir($alumno, $ciclo ?: $this->anio(), 1, false, $unidades);
        $this->vincular($alumno, $encargado);

        return [$encargado, $alumno, $ficha];
    }

    private function anio()
    {
        return (int) date('Y');
    }

    private function dia($cuando)
    {
        return (new DateTimeImmutable($cuando))->format('Y-m-d');
    }

    /** Abre una sesión sin pasar por la contraseña: eso ya lo prueba SesionTest. */
    private function token($usuarioId)
    {
        $token = bin2hex(random_bytes(32));
        DB::table('sesiones_movil')->insert([
            'user_id' => $usuarioId, 'huella' => hash('sha256', $token),
            'vence_en' => $this->dia('+30 days'), 'creada_en' => date('Y-m-d H:i:s'),
        ]);

        return $token;
    }

    private function pedir($usuarioId, $ruta)
    {
        $this->json('GET', "/mobile/v2/$ruta", [], ['Authorization' => 'Bearer ' . $this->token($usuarioId)]);
    }

    private function cuerpo()
    {
        return json_decode($this->response->getContent(), true);
    }

    private function comprobarError($estado, $codigo)
    {
        $this->assertResponseStatus($estado);
        $this->assertEquals($codigo, $this->cuerpo()['error']['codigo']);
    }

    private function seccion($ciclo, $unidades)
    {
        $clave = "$ciclo-$unidades";
        if (!isset($this->secciones[$clave])) {
            $cicloId = DB::table('ciclos')->where('ciclo', $ciclo)->value('id')
                ?: DB::table('ciclos')->insertGetId(['ciclo' => $ciclo, 'activo' => 1]);
            $this->secciones[$clave] = DB::table('ciclo_grados')->insertGetId([
                'ciclo_id' => $cicloId,
                'grado_id' => DB::table('grados')->insertGetId([
                    'nombre' => 'Tercero', 'nivel' => 2, 'cantidad_ingreso_notas' => $unidades,
                ]),
                'seccion_id' => DB::table('secciones')->insertGetId(['letra' => 'A']),
            ]);
        }

        return $this->secciones[$clave];
    }

    private function inscribir($alumnoId, $ciclo, $estado = 1, $devolverAlumno = false, $unidades = 4)
    {
        $ficha = DB::table('ficha_inscripciones')->insertGetId([
            'estudiante_id' => $alumnoId, 'user_id' => $alumnoId,
            'ciclo_grado_id' => $this->seccion($ciclo, $unidades), 'estado' => $estado,
        ]);

        return $devolverAlumno ? $alumnoId : $ficha;
    }

    private function cobrar($fichaId, $vence, array $cambios = [])
    {
        DB::table('ficha_inscripcion_cargos')->insert($cambios + [
            'ficha_inscripcion_id' => $fichaId, 'monto' => 650, 'estado' => 0, 'fecha_limite_pago' => $vence,
            'frecuencia_aplicada' => 0, 'monto_mora_aplicada' => 0, 'total_mora_atrasada' => 0,
        ]);
    }

    private function vincular($alumnoId, $encargadoId, array $vinculo = [])
    {
        DB::table('user_parents')->insert($vinculo + [
            'user_id' => $alumnoId, 'parent_id' => $encargadoId, 'parentesco' => 2, 'es_encargado' => 1,
            'created_at' => '2026-01-01 00:00:00',
        ]);
    }

    private function crearPersona($nombres, $rol)
    {
        return DB::table('users')->insertGetId([
            'first_name' => $nombres, 'last_name' => 'Pérez', 'role' => $rol,
            'fecha_nacimiento' => '1990-01-01', 'genero' => 0,
        ]);
    }
}
