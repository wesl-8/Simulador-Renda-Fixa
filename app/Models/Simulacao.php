<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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


    public function produtoInvestimento(): BelongsTo
    {
        return $this->belongsTo(ProdutoInvestimento::class, 'produto_investimento_id');
    }
}