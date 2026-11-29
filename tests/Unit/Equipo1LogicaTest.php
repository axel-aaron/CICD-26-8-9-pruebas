<?php

namespace Tests\Unit;

use App\Services\Equipo1\ConversionRechazadaException;
use App\Services\Equipo1\ConversorMonedas;
use PHPUnit\Framework\TestCase;

/**
 * Pruebas unitarias de la lógica del conversor de monedas (Equipo 1).
 *
 * Cada integrante agrega sus métodos únicamente dentro de su sección
 * para que las fusiones entre ramas no generen conflictos.
 */
class Equipo1LogicaTest extends TestCase
{
    private ConversorMonedas $conversor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->conversor = new ConversorMonedas;
    }

    // =====================================================================
    // Base del equipo
    // =====================================================================

    public function test_las_monedas_soportadas_son_mxn_usd_y_eur(): void
    {
        $this->assertSame(['MXN', 'USD', 'EUR'], ConversorMonedas::MONEDAS);

        foreach (ConversorMonedas::MONEDAS as $moneda) {
            $this->assertTrue($this->conversor->esMonedaSoportada($moneda));
        }
    }

    public function test_una_excepcion_de_rechazo_conserva_su_codigo_y_mensaje(): void
    {
        $excepcion = new ConversionRechazadaException(
            ConversionRechazadaException::LIMITE_EXCEDIDO,
            'Mensaje de prueba',
        );

        $this->assertSame('LIMITE_EXCEDIDO', $excepcion->codigo());
        $this->assertSame('Mensaje de prueba', $excepcion->getMessage());
    }

    // =====================================================================
    // Integrante 1 (líder) · Matrícula: __________ · Uso correcto
    // =====================================================================

    // =====================================================================
    // Integrante 2 · Matrícula: __________ · Valores límite
    // =====================================================================

    // =====================================================================
    // Integrante 3 · Matrícula: __________ · Entradas inválidas
    // =====================================================================

    // =====================================================================
    // Integrante 4 · Matrícula: __________ · Abuso y manejo de errores
    // =====================================================================

    
public function test_calcula_la_comision_porcentual(): void
{
    $resultado = $this->conversor->calcularComision(
        10000,
        'MXN'
    );

    $this->assertSame(1000, $resultado);
}

public function test_calcula_la_comision_maxima(): void
{
    $resultado = $this->conversor->calcularComision(
        5000000,
        'MXN'
    );

    $this->assertSame(50000, $resultado);
}


}
