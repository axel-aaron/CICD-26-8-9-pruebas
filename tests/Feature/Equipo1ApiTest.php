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

  
public function test_rechaza_una_moneda_destino_no_soportada(): void
{
    $this->postJson(self::CONVERTIR, [
        'monto' => 100,
        'origen' => 'USD',
        'destino' => 'JPY',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['destino']);
}

public function test_rechaza_una_conversion_que_supera_el_limite(): void
{
    $this->postJson(self::CONVERTIR, [
        'monto' => 6000,
        'origen' => 'USD',
        'destino' => 'EUR',
    ])
        ->assertUnprocessable()
        ->assertJsonPath('code', 'LIMITE_EXCEDIDO');
}

}
