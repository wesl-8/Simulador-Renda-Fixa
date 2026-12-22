<?php

namespace App\DTOs;

readonly class DadosEntradaSimulacao
{
    public function __construct(
        public float $aporteInicial,
        public float $aporteMensal,
        public int $prazoDias,
        public string $tipoRentabilidade, // 'prefixado' | 'percentual_cdi'
        public float $valorTaxa, // % a.a. ou % do CDI
        public string $tipoLiquidez, // 'diaria' | 'vencimento'
        public bool $isentoImposto = false,
        public ?float $taxaCdiAnual = null,
        public ?int $produtoInvestimentoId = null,
    ) {}
}