<?php

namespace Tests\Feature;

use App\Models\Simulacao;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimulacaoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_retorna_simulacoes_paginadas(): void
    {
        Simulacao::create([
            'produto_investimento_id' => null,
            'tipo_rentabilidade' => 'prefixado',
            'valor_taxa' => 12.0,
            'taxa_cdi_anual' => null,
            'tipo_liquidez' => 'vencimento',
            'isento_imposto' => false,
            'aporte_inicial' => 1000,
            'aporte_mensal' => 100,
            'prazo_dias' => 365,
            'total_investido' => 2200,
            'total_bruto' => 2350,
            'valor_impostos' => 26.25,
            'total_liquido' => 2323.75,
        ]);

        $response = $this->getJson('/api/simulacoes');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'tipo_rentabilidade',
                        'valor_taxa',
                        'tipo_liquidez',
                        'isento_imposto',
                        'aporte_inicial',
                        'aporte_mensal',
                        'prazo_dias',
                        'total_investido',
                        'total_bruto',
                        'valor_impostos',
                        'total_liquido',
                    ],
                ],
                'meta',
            ]);
    }

    public function test_show_retorna_simulacao_existente_e_404_quando_nao_existe(): void
    {
        $simulacao = Simulacao::create([
            'produto_investimento_id' => null,
            'tipo_rentabilidade' => 'prefixado',
            'valor_taxa' => 10.5,
            'taxa_cdi_anual' => null,
            'tipo_liquidez' => 'diaria',
            'isento_imposto' => true,
            'aporte_inicial' => 500,
            'aporte_mensal' => 0,
            'prazo_dias' => 180,
            'total_investido' => 500,
            'total_bruto' => 525,
            'valor_impostos' => 0,
            'total_liquido' => 525,
        ]);

        $this->getJson("/api/simulacoes/{$simulacao->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $simulacao->id)
            ->assertJsonPath('data.isento_imposto', true);

        $this->getJson('/api/simulacoes/999999')
            ->assertStatus(404);
    }

    public function test_store_ignora_campos_calculados_enviados_no_payload(): void
    {
        $payload = [
            'tipo_rentabilidade' => 'percentual_cdi',
            'valor_taxa' => 110,
            'taxa_cdi_anual' => 12.5,
            'tipo_liquidez' => 'vencimento',
            'isento_imposto' => false,
            'aporte_inicial' => 1000,
            'aporte_mensal' => 200,
            'prazo_dias' => 365,
            // Tentativa de mass assignment / forjar valores no cliente:
            'total_investido' => 1,
            'total_bruto' => 999999999,
            'valor_impostos' => 0,
            'total_liquido' => 999999999,
            'total_investimentos' => 999999999,
        ];

        $response = $this->postJson('/api/simulacoes', $payload);

        $response->assertStatus(201);

        $data = $response->json('data');
        $this->assertNotEquals(999999999, (float) $data['total_bruto']);
        $this->assertNotEquals(999999999, (float) $data['total_liquido']);
        $this->assertNotEquals(1, (float) $data['total_investido']);

        $this->assertDatabaseHas('simulacoes', [
            'id' => $data['id'],
            'prazo_dias' => 365,
        ]);
        $this->assertDatabaseMissing('simulacoes', [
            'id' => $data['id'],
            'total_bruto' => 999999999,
        ]);
    }
}