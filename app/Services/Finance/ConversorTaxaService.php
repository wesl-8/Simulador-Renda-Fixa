<?php

namespace App\Services\Finance;

use InvalidArgumentException;

class ConversorTaxaService
{
    public const DIAS_UTEIS_ANO = 252;

    public function calcularTaxaAnualEfetiva(
        string $tipoRentabilidade,
        float $valorTaxa,
        ?float $taxaCdiAnual = null
    ): float {
        return match ($tipoRentabilidade) {
            'prefixado' => $valorTaxa / 100,
            'percentual_cdi' => $this->calcularTaxaPercentualCdi($valorTaxa, $taxaCdiAnual),
            default => throw new InvalidArgumentException("Tipo de rentabilidade inválido: {$tipoRentabilidade}"),
        };
    }

    public function taxaDiariaDeTaxaAnual(float $taxaAnualDecimal): float
    {
        return pow(1 + $taxaAnualDecimal, 1 / self::DIAS_UTEIS_ANO) - 1;
    }

    private function calcularTaxaPercentualCdi(float $percentualCdi, ?float $taxaCdiAnual): float
    {
        if ($taxaCdiAnual === null || $taxaCdiAnual < 0) {
            throw new InvalidArgumentException('Taxa CDI anual válida é obrigatória para rentabilidade percentual_cdi.');
        }

        return ($taxaCdiAnual / 100) * ($percentualCdi / 100);
    }
}