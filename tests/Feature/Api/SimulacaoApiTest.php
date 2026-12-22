<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimulacaoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_calcula_simulacao_sem_persistir_no_banco(): void
    {
        $payload = [
            'aporte_inicial' => 1000.00,
            'aporte_mensal' => 200.00,
            'prazo_dias' => 90,
            'tipo_rentabilidade' => 'prefixado',
            'valor_taxa' => 12.0,
            'tipo_liquidez' => 'diaria',
            'isento_imposto' => false,
        ];

        $response = $this->postJson('/api/simulacoes/calcular', $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'parametros',
                'resultado' => [
                    'total_investido',
                    'rendimento_bruto',
                    'total_bruto',
                    'aliquota_iof',
                    'valor_iof',
                    'aliquota_ir',
                    'valor_ir',
                    'valor_impostos',
                    'total_liquido',
                    'evolucao_mensal',
                ],
            ]);

        $this->assertDatabaseCount('simulacoes', 0);
    }

    public function test_cria_e_persiste_simulacao_no_banco(): void
    {
        $payload = [
            'aporte_inicial' => 2000.00,
            'aporte_mensal' => 300.00,
            'prazo_dias' => 180,
            'tipo_rentabilidade' => 'percentual_cdi',
            'valor_taxa' => 100.0,
            'taxa_cdi_anual' => 11.25,
            'tipo_liquidez' => 'diaria',
            'isento_imposto' => false,
        ];

        $response = $this->postJson('/api/simulacoes', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.prazo_dias', 180)
            ->assertJsonPath('data.tipo_rentabilidade', 'percentual_cdi');

        $this->assertDatabaseHas('simulacoes', [
            'prazo_dias' => 180,
            'tipo_rentabilidade' => 'percentual_cdi',
        ]);
    }

    public function test_retorna_erro_de_validacao_quando_falta_taxa_cdi_no_percentual_cdi(): void
    {
        $payload = [
            'aporte_inicial' => 1000.00,
            'prazo_dias' => 60,
            'tipo_rentabilidade' => 'percentual_cdi',
            'valor_taxa' => 100.0,
            'tipo_liquidez' => 'diaria',
        ];

        $response = $this->postJson('/api/simulacoes/calcular', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['taxa_cdi_anual']);
    }
}