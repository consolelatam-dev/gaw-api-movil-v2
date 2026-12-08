<?php

class PantallaLoginTest extends TestCase
{
    public function testSinSesionLaPaginaInicialMuestraElLogin()
    {
        $this->visit('/')
             ->assertResponseOk()
             ->see('GAW | Gestión Alumnos Web')
             ->see('id="form-login"')
             ->see('name="password"');
    }
}
