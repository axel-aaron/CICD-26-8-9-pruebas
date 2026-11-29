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

    public function test_convierte_dolares_a_pesos_descontando_la_comision_porcentual(): void
    {
        $resultado = $this->conversor->convertir(10000, 'USD', 'MXN');

        $this->assertSame([
            'origen' => 'USD',
            'destino' => 'MXN',
            'monto' => '100.00',
            'tasa' => '18.500000',
            'comision' => '1.50',
            'monto_neto' => '98.50',
            'monto_convertido' => '1822.25',
        ], $resultado);
    }

    public function test_convierte_pesos_a_euros_con_la_comision_dentro_del_rango(): void
    {
        $resultado = $this->conversor->convertir(100000, 'MXN', 'EUR');

        $this->assertSame('15.00', $resultado['comision']);
        $this->assertSame('985.00', $resultado['monto_neto']);
        $this->assertSame('0.050000', $resultado['tasa']);
        $this->assertSame('49.25', $resultado['monto_convertido']);
    }

    public function test_convierte_euros_a_dolares_usando_la_tasa_cruzada(): void
    {
        $resultado = $this->conversor->convertir(20000, 'EUR', 'USD');

        $this->assertSame('1.081081', $resultado['tasa']);
        $this->assertSame('3.00', $resultado['comision']);
        $this->assertSame('212.97', $resultado['monto_convertido']);
        $this->assertEqualsWithDelta(
            1.0,
            $this->conversor->tasa('EUR', 'USD') * $this->conversor->tasa('USD', 'EUR'),
            0.000001,
        );
    }

    // =====================================================================
    // Integrante 2 · Matrícula: __________ · Valores límite
    // =====================================================================

    // =====================================================================
    // Integrante 3 · Matrícula: __________ · Entradas inválidas
    // =====================================================================

    // =====================================================================
    // Integrante 4 · Matrícula: __________ · Abuso y manejo de errores
    // =====================================================================
}
