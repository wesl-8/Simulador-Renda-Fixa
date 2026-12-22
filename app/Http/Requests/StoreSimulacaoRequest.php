<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSimulacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'produto_investimento_id' => ['nullable', 'integer', 'exists:produtos_investimento,id'],
            'aporte_inicial' => ['required', 'numeric', 'min:0'],
            'aporte_mensal' => ['nullable', 'numeric', 'min:0'],
            'prazo_dias' => ['required', 'integer', 'min:1', 'max:36500'],
            'tipo_rentabilidade' => ['required', 'string', Rule::in(['prefixado', 'percentual_cdi'])],
            'valor_taxa' => ['required', 'numeric', 'min:0.0001'],
            'taxa_cdi_anual' => [
                'nullable',
                'required_if:tipo_rentabilidade,percentual_cdi',
                'numeric',
                'min:0',
            ],
            'tipo_liquidez' => ['required', 'string', Rule::in(['diaria', 'vencimento'])],
            'isento_imposto' => ['nullable', 'boolean'],
        ];
    }
}