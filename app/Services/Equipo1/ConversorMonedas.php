<?php

namespace App\Services\Equipo1;

use InvalidArgumentException;

/**
 * Conversor de monedas del Equipo 1.
 *
 * Todos los cálculos se hacen con enteros en centavos para evitar
 * errores de redondeo de los números de punto flotante.
 */
class ConversorMonedas
{
    /** @var list<string> */
    public const MONEDAS = ['MXN', 'USD', 'EUR'];

    /**
     * Valor de una unidad de cada moneda expresado en centavos de MXN.
     * Ejemplo: 1 USD = 18.50 MXN = 1850 centavos.
     *
     * @var array<string, int>
     */
    public const TASAS_EN_CENTAVOS_MXN = [
        'MXN' => 100,
        'USD' => 1850,
        'EUR' => 2000,
    ];

    /** Comisión expresada en milésimas: 15 = 1.5 %. */
    public const COMISION_MILESIMAS = 15;

    /** Comisión mínima: 10.00 MXN (o su equivalente). */
    public const COMISION_MINIMA_CENTAVOS_MXN = 1000;

    /** Comisión máxima: 500.00 MXN (o su equivalente). */
    public const COMISION_MAXIMA_CENTAVOS_MXN = 50000;

    /** Límite por operación: 100,000.00 MXN (o su equivalente). */
    public const LIMITE_OPERACION_CENTAVOS_MXN = 10000000;

    public function esMonedaSoportada(string $moneda): bool
    {
        return in_array($moneda, self::MONEDAS, true);
    }

    /**
     * Cuántas unidades de la moneda destino equivalen a una unidad de la moneda origen.
     */
    public function tasa(string $origen, string $destino): float
    {
        return $this->tasaEnCentavosMxn($origen) / $this->tasaEnCentavosMxn($destino);
    }

    /**
     * Convierte centavos de cualquier moneda soportada a centavos de MXN.
     */
    public function aCentavosMxn(int $centavos, string $moneda): int
    {
        return (int) round($centavos * $this->tasaEnCentavosMxn($moneda) / 100);
    }

    /**
     * Convierte centavos de MXN a centavos de la moneda indicada.
     */
    public function desdeCentavosMxn(int $centavosMxn, string $moneda): int
    {
        return (int) round($centavosMxn * 100 / $this->tasaEnCentavosMxn($moneda));
    }

    /**
     * Comisión del 1.5 % sobre el monto, acotada entre el mínimo y el máximo
     * permitidos. Se cobra en la moneda de origen.
     */
    public function calcularComision(int $montoCentavos, string $moneda): int
    {
        $porcentual = (int) round($montoCentavos * self::COMISION_MILESIMAS / 1000);
        $minima = $this->desdeCentavosMxn(self::COMISION_MINIMA_CENTAVOS_MXN, $moneda);
        $maxima = $this->desdeCentavosMxn(self::COMISION_MAXIMA_CENTAVOS_MXN, $moneda);

        return max($minima, min($maxima, $porcentual));
    }

    /**
     * Realiza la conversión completa aplicando todas las reglas de negocio.
     *
     * @return array{origen: string, destino: string, monto: string, tasa: string, comision: string, monto_neto: string, monto_convertido: string}
     *
     * @throws InvalidArgumentException si los datos no tienen un formato válido
     * @throws ConversionRechazadaException si se incumple una regla de negocio
     */
    public function convertir(int $montoCentavos, string $origen, string $destino): array
    {
        if ($montoCentavos <= 0) {
            throw new InvalidArgumentException('El monto debe ser mayor que cero.');
        }

        $this->tasaEnCentavosMxn($origen);
        $this->tasaEnCentavosMxn($destino);

        if ($origen === $destino) {
            throw new ConversionRechazadaException(
                ConversionRechazadaException::MISMA_MONEDA,
                'La moneda de origen y la de destino deben ser distintas.',
            );
        }

        if ($this->aCentavosMxn($montoCentavos, $origen) > self::LIMITE_OPERACION_CENTAVOS_MXN) {
            throw new ConversionRechazadaException(
                ConversionRechazadaException::LIMITE_EXCEDIDO,
                'La operación supera el límite de 100,000.00 MXN o su equivalente.',
            );
        }

        $comision = $this->calcularComision($montoCentavos, $origen);
        $neto = $montoCentavos - $comision;

        $convertido = $neto > 0
            ? (int) round($neto * $this->tasaEnCentavosMxn($origen) / $this->tasaEnCentavosMxn($destino))
            : 0;

        if ($convertido < 1) {
            throw new ConversionRechazadaException(
                ConversionRechazadaException::MONTO_INSUFICIENTE,
                'El monto no alcanza para cubrir la comisión de la operación.',
            );
        }

        return [
            'origen' => $origen,
            'destino' => $destino,
            'monto' => $this->formatearCentavos($montoCentavos),
            'tasa' => number_format($this->tasa($origen, $destino), 6, '.', ''),
            'comision' => $this->formatearCentavos($comision),
            'monto_neto' => $this->formatearCentavos($neto),
            'monto_convertido' => $this->formatearCentavos($convertido),
        ];
    }

    /**
     * Da formato de texto con dos decimales a una cantidad en centavos (1850 → "18.50").
     */
    public function formatearCentavos(int $centavos): string
    {
        $signo = $centavos < 0 ? '-' : '';
        $absoluto = abs($centavos);

        return sprintf('%s%d.%02d', $signo, intdiv($absoluto, 100), $absoluto % 100);
    }

    private function tasaEnCentavosMxn(string $moneda): int
    {
        if (! isset(self::TASAS_EN_CENTAVOS_MXN[$moneda])) {
            throw new InvalidArgumentException('Moneda no soportada.');
        }

        return self::TASAS_EN_CENTAVOS_MXN[$moneda];
    }
}
