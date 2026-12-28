<?php

use App\Version\CommitDesplegado;

class VersionProyectoTest extends TestCase
{
    const COMMIT = '2f76d27aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';

    private $carpetaGit;

    public function setUp()
    {
        parent::setUp();
        $this->carpetaGit = sys_get_temp_dir() . '/git_' . uniqid();
        mkdir($this->carpetaGit . '/refs/heads', 0777, true);
    }

    public function tearDown()
    {
        File::deleteDirectory($this->carpetaGit);
        parent::tearDown();
    }

    private function escribir($archivo, $contenido)
    {
        file_put_contents($this->carpetaGit . '/' . $archivo, $contenido);
    }

    private function commitLeido()
    {
        return (new CommitDesplegado($this->carpetaGit))->corto();
    }

    public function testLeeElCommitDeLaRamaActual()
    {
        $this->escribir('HEAD', "ref: refs/heads/master\n");
        $this->escribir('refs/heads/master', self::COMMIT . "\n");

        $this->assertEquals('2f76d27', $this->commitLeido());
    }

    public function testLeeElCommitCuandoGitEmpaquetoLasRamas()
    {
        $otro = str_repeat('b', 40);
        $this->escribir('HEAD', "ref: refs/heads/master\n");
        $this->escribir('packed-refs', "# pack-refs with: peeled\n$otro refs/remotes/origin/master\n" . self::COMMIT . " refs/heads/master\n");

        $this->assertEquals('2f76d27', $this->commitLeido());
    }

    public function testLeeElCommitCuandoNoHayRamaActiva()
    {
        $this->escribir('HEAD', self::COMMIT . "\n");

        $this->assertEquals('2f76d27', $this->commitLeido());
    }

    public function testSinDatosDeGitNoHayCommit()
    {
        $this->assertNull($this->commitLeido());
    }

    public function testLaVersionSeConsultaSinIniciarSesion()
    {
        config(['version.numero' => '9.8.7']);
        $this->escribir('HEAD', self::COMMIT);
        $this->app->instance(CommitDesplegado::class, new CommitDesplegado($this->carpetaGit));

        $this->visit('/version')
             ->see('9.8.7')
             ->see('2f76d27');
    }

    public function testLaVersionSeMuestraAunqueNoHayaCommit()
    {
        config(['version.numero' => '9.8.7']);
        $this->app->instance(CommitDesplegado::class, new CommitDesplegado($this->carpetaGit));

        $this->visit('/version')
             ->see('9.8.7')
             ->see('No disponible');
    }

    public function testElLoginPideLosScriptsConLaVersionDelProyecto()
    {
        config(['version.numero' => '9.8.7']);

        $html = view('login')->render();

        $this->assertContains('app/js/generic.js?version=9.8.7', $html);
        $this->assertContains('app/js/login.js?version=9.8.7', $html);
    }

    public function testLaPaginaPrincipalPideLosScriptsConLaVersionDelProyecto()
    {
        config(['version.numero' => '9.8.7']);

        $html = view('script')->render();

        $this->assertContains('app/js/generic.js?version=9.8.7', $html);
        $this->assertContains('app/js/content.js?version=9.8.7', $html);
        $this->assertContains('app/js/preguntar.js?version=9.8.7', $html);
    }
}
