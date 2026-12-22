<?php

namespace Database\Seeders;

use App\Models\ProdutoInvestimento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdutoInvestimentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produtos = [
            [
                'nome' => 'CDB Liquidez Diária 100% CDI',
                'tipo_rentabilidade' => 'percentual_cdi',
                'valor_taxa' => 100.0000,
                'tipo_liquidez' => 'diaria',
                'isento_imposto' => false,
            ],
            [
                'nome' => 'Caixinha / Conta Liquidez Diária 115% CDI',
                'tipo_rentabilidade' => 'percentual_cdi',
                'valor_taxa' => 100.000,
                'tipo_liquidez' => 'diaria',
                'isento_imposto' => false,
            ],
            [
                'nome' => 'Caixinha / Conta Liquidez Diária 102% CDI',
                'tipo_rentabilidade' => 'percentual_cdi',
                'valor_taxa' => 102.0000,
                'tipo_liquidez' => 'diaria',
                'isento_imposto' => false,
            ],
            [
                'nome' => 'LCI Vencimento 360d Prefixada 11,50% a.a.',
                'tipo_rentabilidade' => 'prefixado',
                'valor_taxa' => 11.5000,
                'tipo_liquidez' => 'vencimento',
                'isento_imposto' => true,
            ],
            [
                'nome' => 'CDB Vencimento 730d 115% CDI',
                'tipo_rentabilidade' => 'percentual_cdi',
                'valor_taxa' => 115.0000,
                'tipo_liquidez' => 'vencimento',
                'isento_imposto' => false,
            ],
        
        ];
        foreach($produtos as $produto){
            ProdutoInvestimento::updatedOrCreate(
                ['nome' => $produto['nome']],
                $produto
            );
        }
    }
}
