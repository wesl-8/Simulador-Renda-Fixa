<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Ramsey\Uuid\Type\Decimal;

class Simulacao extends Model
{
    protected $table = 'simulacoes';

    protected $fillable = [
    'produto_investimento_id',
    'tipo_rentabilidade',
    'valor_taxa',
    'taxa_cdi_anual',
    'tipo_liquidez',
    'isento_imposto',
    'aporte_inicial',
    'aporte_mensal',
    'prazo_dias',
    'total_investido',
    'total_bruto',
    'valor_impostos',
    'total_liquido',
];

protected function casts(): array
{
    return[
        'produto_investimento_id' => 'integer',
        'valor_taxa' => 'decimal:4',
        'taxa_cdi_anual' => 'decimal:4',
        'isento_imposto' => 'boolean',
        'aporte_inicial' =>  'decimal:2',
        'aporte_mensal' => 'decimal:2',
        'prazo_dias' => 'integer',
        'total_investido' => 'decimal:2',
            'total_bruto' => 'decimal:2',
            'valor_impostos' => 'decimal:2',
            'total_liquido' => 'decimal:2',
        ];
    }


    public function produtoInvestimento(): BelongsTo
    {
        return $this->belongsTo(ProdutoInvestimento::class, 'produto_investimento_id');
    }
}