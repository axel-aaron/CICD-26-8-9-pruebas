<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Pruebas funcionales de la API del conversor de monedas (Equipo 1).
 *
 * Cada integrante agrega sus métodos únicamente dentro de su sección
 * para que las fusiones entre ramas no generen conflictos.
 */
class Equipo1ApiTest extends TestCase
{
    private const CONVERTIR = '/api/equipo-1/convertir';

    private const TASAS = '/api/equipo-1/tasas';

    // =====================================================================
    // Base del equipo
    // =====================================================================

    public function test_publica_las_tasas_y_reglas_del_conversor(): void
    {
        $this->getJson(self::TASAS)
            ->assertOk()
            ->assertExactJson([
                'success' => true,
                'data' => [
                    'monedas' => ['MXN', 'USD', 'EUR'],
                    'tasas_en_mxn' => [
                        'MXN' => '1.00',
                        'USD' => '18.50',
                        'EUR' => '20.00',
                    ],
                    'comision' => [
                        'porcentaje' => '1.5',
                        'minima_mxn' => '10.00',
                        'maxima_mxn' => '500.00',
                    ],
                    'limite_operacion_mxn' => '100000.00',
                ],
            ]);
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

    public function test_ignora_tasa_y_comision_enviadas_por_el_cliente(): void
    {
        $this->postJson(self::CONVERTIR, [
            'monto' => 100,
            'origen' => 'USD',
            'destino' => 'MXN',
            'tasa' => '999',
            'comision' => '0',
            'monto_convertido' => '1000000',
        ])
            ->assertOk()
            ->assertJsonPath('data.tasa', '18.500000')
            ->assertJsonPath('data.comision', '1.50')
            ->assertJsonPath('data.monto_convertido', '1822.25');
    }

    public function test_rechaza_la_misma_moneda_en_origen_y_destino(): void
    {
        $this->postJson(self::CONVERTIR, [
            'monto' => 100,
            'origen' => 'EUR',
            'destino' => 'EUR',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath(
                'errors.destino.0',
                'La moneda de destino debe ser distinta a la de origen.'
            );
    }

    public function test_rechaza_una_conversion_que_supera_el_limite_con_codigo_de_negocio(): void
    {
        $this->postJson(self::CONVERTIR, [
            'monto' => 6000,
            'origen' => 'USD',
            'destino' => 'EUR',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('code', 'LIMITE_EXCEDIDO')
            ->assertJsonMissingPath('data')
            ->assertJsonMissingPath('errors');
    }

    public function test_los_errores_no_exponen_informacion_interna_ni_repiten_la_entrada(): void
    {
        $this->postJson(self::CONVERTIR, [
            'monto' => ['$gt' => 0],
            'origen' => "USD' OR '1'='1",
            'destino' => '<script>alert(1)</script>',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['monto', 'origen', 'destino'])
            ->assertJsonMissingPath('exception')
            ->assertJsonMissingPath('file')
            ->assertJsonMissingPath('line')
            ->assertJsonMissingPath('trace')
            ->assertDontSee("OR '1'='1", false)
            ->assertDontSee('<script>', false);
    }

    public function test_solo_permite_el_metodo_post_para_convertir(): void
    {
        $this->getJson(self::CONVERTIR)->assertMethodNotAllowed();
        $this->putJson(self::CONVERTIR, ['monto' => 100])->assertMethodNotAllowed();
        $this->deleteJson(self::CONVERTIR)->assertMethodNotAllowed();
    }

}
