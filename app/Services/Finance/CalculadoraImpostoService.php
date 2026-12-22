<?php

namespace App\Services\Finance;

class CalculadoraImpostoService
{
    /**
     * Tabela regressiva oficial de IOF por dia corrido (1 a 29).
     *
     * @var array<int, float>
     */
    private const TABELA_IOF_POR_DIA = [
        1 => 0.96, 2 => 0.93, 3 => 0.90, 4 => 0.86, 5 => 0.83,
        6 => 0.80, 7 => 0.76, 8 => 0.73, 9 => 0.70, 10 => 0.66,
        11 => 0.63, 12 => 0.60, 13 => 0.56, 14 => 0.53, 15 => 0.50,
        16 => 0.46, 17 => 0.43, 18 => 0.40, 19 => 0.36, 20 => 0.33,
        21 => 0.30, 22 => 0.26, 23 => 0.23, 24 => 0.20, 25 => 0.16,
        26 => 0.13, 27 => 0.10, 28 => 0.06, 29 => 0.03,
    ];

    public function aliquotaIof(int $prazoDias, bool $isentoImposto = false): float
    {
        if ($isentoImposto || $prazoDias <= 0 || $prazoDias >= 30) {
            return 0.0;
        }

        return self::TABELA_IOF_POR_DIA[$prazoDias] ?? 0.0;
    }

    public function aliquotaIr(int $prazoDias, bool $isentoImposto = false): float
    {
        if ($isentoImposto) {
            return 0.0;
        }

        if ($prazoDias <= 180) {
            return 0.225;
        }

        if ($prazoDias <= 360) {
            return 0.20;
        }

        if ($prazoDias <= 720) {
            return 0.175;
        }

        return 0.15;
    }

    /**
     * @return array{aliquota_iof: float, valor_iof: float, aliquota_ir: float, valor_ir: float, valor_impostos: float}
     */
    public function calcular(float $rendimentoBruto, int $prazoDias, bool $isentoImposto = false): array
    {
        if ($rendimentoBruto <= 0 || $isentoImposto) {
            return [
                'aliquota_iof' => 0.0,
                'valor_iof' => 0.0,
                'aliquota_ir' => 0.0,
                'valor_ir' => 0.0,
                'valor_impostos' => 0.0,
            ];
        }

        $aliquotaIof = $this->aliquotaIof($prazoDias, false);
        $valorIof = round($rendimentoBruto * $aliquotaIof, 2);

        $baseIr = max(0.0, $rendimentoBruto - $valorIof);
        $aliquotaIr = $this->aliquotaIr($prazoDias, false);
        $valorIr = round($baseIr * $aliquotaIr, 2);

        $valorImpostos = round($valorIof + $valorIr, 2);

        return [
            'aliquota_iof' => $aliquotaIof,
            'valor_iof' => $valorIof,
            'aliquota_ir' => $aliquotaIr,
            'valor_ir' => $valorIr,
            'valor_impostos' => $valorImpostos,
        ];
    }
}