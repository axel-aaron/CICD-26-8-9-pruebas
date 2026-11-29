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

    public function test_rechaza_convertir_hacia_la_misma_moneda(): void
    {
        try {
            $this->conversor->convertir(10000, 'USD', 'USD');
            $this->fail('Se esperaba ConversionRechazadaException.');
        } catch (ConversionRechazadaException $e) {
            $this->assertSame(
                ConversionRechazadaException::MISMA_MONEDA,
                $e->codigo()
            );
        }
    }

    public function test_rechaza_operaciones_que_superan_el_limite_equivalente_en_mxn(): void
    {
        foreach ([[540541, 'USD'], [500001, 'EUR']] as [$monto, $moneda]) {
            try {
                $this->conversor->convertir($monto, $moneda, 'MXN');
                $this->fail("Se esperaba el rechazo de {$monto} centavos de {$moneda}.");
            } catch (ConversionRechazadaException $e) {
                $this->assertSame(
                    ConversionRechazadaException::LIMITE_EXCEDIDO,
                    $e->codigo()
                );
            }
        }
    }

    public function test_rechaza_montos_que_la_comision_deja_en_cero(): void
    {
        foreach ([1000, 1001] as $monto) {
            try {
                $this->conversor->convertir($monto, 'MXN', 'USD');
                $this->fail("Se esperaba el rechazo de {$monto} centavos.");
            } catch (ConversionRechazadaException $e) {
                $this->assertSame(
                    ConversionRechazadaException::MONTO_INSUFICIENTE,
                    $e->codigo()
                );
            }
        }
    }

}
