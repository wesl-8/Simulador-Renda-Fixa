<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SimulacaoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'produto_investimento_id' => $this->produto_investimento_id,
            'produto_investimento' => $this->whenLoaded('produtoInvestimento', fn () => [
                'id' => $this->produtoInvestimento->id,
                'nome' => $this->produtoInvestimento->nome ?? null,
                'tipo_rentabilidade' => $this->produtoInvestimento->tipo_rentabilidade,
                'tipo_liquidez' => $this->produtoInvestimento->tipo_liquidez,
                'isento_imposto' => (bool) $this->produtoInvestimento->isento_imposto,
            ]),
            'tipo_rentabilidade' => $this->tipo_rentabilidade,
            'valor_taxa' => $this->valor_taxa,
            'taxa_cdi_anual' => $this->taxa_cdi_anual,
            'tipo_liquidez' => $this->tipo_liquidez,
            'isento_imposto' => (bool) $this->isento_imposto,
            'aporte_inicial' => $this->aporte_inicial,
            'aporte_mensal' => $this->aporte_mensal,
            'prazo_dias' => $this->prazo_dias,
            'total_investido' => $this->total_investido,
            'total_bruto' => $this->total_bruto,
            'valor_impostos' => $this->valor_impostos,
            'total_liquido' => $this->total_liquido,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
} 