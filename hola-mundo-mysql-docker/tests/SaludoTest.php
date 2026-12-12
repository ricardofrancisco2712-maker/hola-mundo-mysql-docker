<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/saludo.php';

final class SaludoTest extends TestCase
{
    public function testSaludoPorDefectoEsHolaMundo(): void
    {
        $this->assertSame('¡Hola Mundo!', obtenerSaludo());
    }

    public function testSaludoConNombre(): void
    {
        $this->assertSame('¡Hola Ricardo!', obtenerSaludo('Ricardo'));
    }

    public function testNombreVacioUsaSaludoPorDefecto(): void
    {
        $this->assertSame('¡Hola Mundo!', obtenerSaludo('   '));
    }
}
