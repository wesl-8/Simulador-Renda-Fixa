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

protected function prepareForValidation(): void
{
    // Garante que campos calculados no servidor nunca entrem via request,
    // mesmo que alguém os envie no JSON.
    foreach ([
        'total_investido',
        'total_bruto',
        'valor_impostos',
        'total_liquido',
        'total_investimentos',
    ] as $campo) {
        $this->request->remove($campo);
    }
}

   public function rules(): array
    {
        return [
            'produto_investimento_id' => ['nullable', 'integer', Rule::exists('produtos_investimento', 'id')],
            'tipo_rentabilidade' => ['nullable', 'string', 'max:50'],
            'valor_taxa' => ['nullable', 'numeric', 'min:0'],
            'taxa_cdi_anual' => [
                'nullable',
                'numeric',
                'min:0',
                Rule::requiredIf(function () {
                    $tipo = $this->input('tipo_rentabilidade');

                    return $tipo === 'percentual_cdi'
                        && blank($this->input('produto_investimento_id'));
                }),
            ],
            'tipo_liquidez' => ['nullable', 'string', 'max:50'],
            'isento_imposto' => ['sometimes', 'boolean'],
            'aporte_inicial' => ['required', 'numeric', 'min:0'],
            'aporte_mensal' => ['nullable', 'numeric', 'min:0'],
            'prazo_dias' => ['required', 'integer', 'min:1'],
        ];
    }
}