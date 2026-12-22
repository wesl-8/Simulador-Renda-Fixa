<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProdutoInvestimento extends Model
{
    use HasFactory;

    protected $table = 'produtos_investimento';

    protected $fillable = [
        'nome',
        'tipo_rentabilidade',
        'valor_taxa',
        'tipo_liquidez',
        'isento_imposto',
    ];
    protected function casts(): array
    {
        return[
            'valor_taxa' => 'decimal:4',
            'isento_imposto' => 'boolean',
        ];
    }
    public function simulacoes(): HasMany
    {
        return $this->hasMany(Simulacao::class, 'produto_investimento_id');
    }
}
