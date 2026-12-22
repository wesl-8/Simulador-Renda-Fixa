<?php

namespace App\Services\Finance;

use App\DTOs\DadosEntradaSimulacao;
use App\DTOs\ResultadoSimulacao;
use InvalidArgumentException;

class SimuladorRendaFixaService
{
    public function __construct(
        private readonly ConversorTaxaService $conversorTaxa,
        private readonly CalculadoraImpostoService $calculadoraImposto,
    ) {}

    public function simular(DadosEntradaSimulacao $entrada): ResultadoSimulacao
    {
        if ($entrada->prazoDias <= 0) {
            throw new InvalidArgumentException('O prazo em dias deve ser maior que zero.');
        }

        if ($entrada->aporteInicial < 0 || $entrada->aporteMensal < 0) {
            throw new InvalidArgumentException('Os aportes não podem ser negativos.');
        }

        $taxaAnualEfetiva = $this->conversorTaxa->calcularTaxaAnualEfetiva(
            $entrada->tipoRentabilidade,
            $entrada->valorTaxa,
            $entrada->taxaCdiAnual
        );

        $taxaDiaria = $this->conversorTaxa->taxaDiariaDeTaxaAnual($taxaAnualEfetiva);

        $saldoBruto = $entrada->aporteInicial;
        $totalInvestido = $entrada->aporteInicial;
        $evolucaoMensal = [];

        for ($dia = 1; $dia <= $entrada->prazoDias; $dia++) {
            $saldoBruto *= (1 + $taxaDiaria);

            if ($dia % 30 === 0 && $entrada->aporteMensal > 0) {
                $saldoBruto += $entrada->aporteMensal;
                $totalInvestido += $entrada->aporteMensal;
            }

            if ($dia % 30 === 0 || $dia === $entrada->prazoDias) {
                $rendimentoParcial = max(0.0, $saldoBruto - $totalInvestido);
                $impostosParciais = $this->calculadoraImposto->calcular(
                    $rendimentoParcial,
                    $dia,
                    $entrada->isentoImposto
                );

                $evolucaoMensal[] = [
                    'dia' => $dia,
                    'mes' => (int) ceil($dia / 30),
                    'total_investido' => round($totalInvestido, 2),
                    'total_bruto' => round($saldoBruto, 2),
                    'valor_impostos' => $impostosParciais['valor_impostos'],
                    'total_liquido' => round($saldoBruto - $impostosParciais['valor_impostos'], 2),
                ];
            }
        }

        $totalInvestidoArredondado = round($totalInvestido, 2);
        $totalBrutoArredondado = round($saldoBruto, 2);
        $rendimentoBruto = round(max(0.0, $totalBrutoArredondado - $totalInvestidoArredondado), 2);

        $impostos = $this->calculadoraImposto->calcular(
            $rendimentoBruto,
            $entrada->prazoDias,
            $entrada->isentoImposto
        );

        $totalLiquido = round($totalBrutoArredondado - $impostos['valor_impostos'], 2);

        return new ResultadoSimulacao(
            totalInvestido: $totalInvestidoArredondado,
            rendimentoBruto: $rendimentoBruto,
            totalBruto: $totalBrutoArredondado,
            aliquotaIof: $impostos['aliquota_iof'],
            valorIof: $impostos['valor_iof'],
            aliquotaIr: $impostos['aliquota_ir'],
            valorIr: $impostos['valor_ir'],
            valorImpostos: $impostos['valor_impostos'],
            totalLiquido: $totalLiquido,
            evolucaoMensal: $evolucaoMensal,
        );
    }
}