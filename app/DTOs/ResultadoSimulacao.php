<?php

namespace App\DTOs;

readonly class ResultadoSimulacao
{
    /**
     * @param array<int, array<string, mixed>> $evolucaoMensal
     */
    public function __construct(
        public float $totalInvestido,
        public float $rendimentoBruto,
        public float $totalBruto,
        public float $aliquotaIof,
        public float $valorIof,
        public float $aliquotaIr,
        public float $valorIr,
        public float $valorImpostos,
        public float $totalLiquido,
        public array $evolucaoMensal = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'total_investido' => $this->totalInvestido,
            'rendimento_bruto' => $this->rendimentoBruto,
            'total_bruto' => $this->totalBruto,
            'aliquota_iof' => $this->aliquotaIof,
            'valor_iof' => $this->valorIof,
            'aliquota_ir' => $this->aliquotaIr,
            'valor_ir' => $this->valorIr,
            'valor_impostos' => $this->valorImpostos,
            'total_liquido' => $this->totalLiquido,
            'evolucao_mensal' => $this->evolucaoMensal,
        ];
    }
}