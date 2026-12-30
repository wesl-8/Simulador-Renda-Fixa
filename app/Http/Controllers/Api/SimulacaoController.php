<?php

namespace App\Http\Controllers\Api;

use App\DTOs\DadosEntradaSimulacao;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSimulacaoRequest;
use App\Models\ProdutoInvestimento;
use App\Models\Simulacao;
use App\Services\Finance\SimuladorRendaFixaService;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\SimulacaoResource;

class SimulacaoController extends Controller
{
    public function __construct(
        private readonly SimuladorRendaFixaService $simulador,
    ) {}

    public function index(): JsonResponse
    {
        $simulacoes = Simulacao::query()
            ->with('produtoInvestimento')
            ->latest()
            ->paginate(15);

        return SimulacaoResource::collection($simulacoes)->response();
    }

    public function show(Simulacao $simulacao): JsonResponse
    {
        $simulacao->load('produtoInvestimento');

        return response()->json([
            'data' => $simulacao,
        ]);
    }

    public function calcular(StoreSimulacaoRequest $request): JsonResponse
    {
        $entrada = $this->montarDto($request->validated());
        $resultado = $this->simulador->simular($entrada);

        return response()->json([
            'parametros' => [
                'produto_investimento_id' => $entrada->produtoInvestimentoId,
                'aporte_inicial' => $entrada->aporteInicial,
                'aporte_mensal' => $entrada->aporteMensal,
                'prazo_dias' => $entrada->prazoDias,
                'tipo_rentabilidade' => $entrada->tipoRentabilidade,
                'valor_taxa' => $entrada->valorTaxa,
                'taxa_cdi_anual' => $entrada->taxaCdiAnual,
                'tipo_liquidez' => $entrada->tipoLiquidez,
                'isento_imposto' => $entrada->isentoImposto,
            ],
            'resultado' => $resultado->toArray(),
        ]);
    }

    public function store(StoreSimulacaoRequest $request): JsonResponse
    {
        $dados = $request->validated();
        $entrada = $this->montarDto($dados);
        $resultado = $this->simulador->simular($entrada);

        $simulacao = Simulacao::create([
            'produto_investimento_id' => $entrada->produtoInvestimentoId,
            'tipo_rentabilidade' => $entrada->tipoRentabilidade,
            'valor_taxa' => $entrada->valorTaxa,
            'taxa_cdi_anual' => $entrada->taxaCdiAnual,
            'tipo_liquidez' => $entrada->tipoLiquidez,
            'isento_imposto' => $entrada->isentoImposto,
            'aporte_inicial' => $entrada->aporteInicial,
            'aporte_mensal' => $entrada->aporteMensal,
            'prazo_dias' => $entrada->prazoDias,
            'total_investido' => $resultado->totalInvestido,
            'total_bruto' => $resultado->totalBruto,
            'valor_impostos' => $resultado->valorImpostos,
            'total_liquido' => $resultado->totalLiquido,
        ]);

        return response()->json([
            'message' => 'Simulação salva com sucesso.',
            'data' => $simulacao,
            'evolucao_mensal' => $resultado->evolucaoMensal,
        ], 201);
    }

    /**
     * @param array<string, mixed> $dados
     */
    private function montarDto(array $dados): DadosEntradaSimulacao
    {
        $produto = null;
        if (! empty($dados['produto_investimento_id'])) {
            $produto = ProdutoInvestimento::find($dados['produto_investimento_id']);
        }

        $tipoRentabilidade = (string) ($dados['tipo_rentabilidade'] ?? $produto?->tipo_rentabilidade ?? 'prefixado');
        $valorTaxa = (float) ($dados['valor_taxa'] ?? $produto?->valor_taxa ?? 0);
        $tipoLiquidez = (string) ($dados['tipo_liquidez'] ?? $produto?->tipo_liquidez ?? 'diaria');
        $isentoImposto = array_key_exists('isento_imposto', $dados)
            ? (bool) $dados['isento_imposto']
            : (bool) ($produto?->isento_imposto ?? false);

        return new DadosEntradaSimulacao(
            aporteInicial: (float) $dados['aporte_inicial'],
            aporteMensal: (float) ($dados['aporte_mensal'] ?? 0),
            prazoDias: (int) $dados['prazo_dias'],
            tipoRentabilidade: $tipoRentabilidade,
            valorTaxa: $valorTaxa,
            tipoLiquidez: $tipoLiquidez,
            isentoImposto: $isentoImposto,
            taxaCdiAnual: isset($dados['taxa_cdi_anual']) ? (float) $dados['taxa_cdi_anual'] : null,
            produtoInvestimentoId: $produto?->id,
        );
    }
}