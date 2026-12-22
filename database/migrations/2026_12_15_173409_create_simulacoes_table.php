<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('simulacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produto_investimento_id')->nullable()
            ->constrained('produtos_investimento')
            ->nullOnDelete();

            $table->string('tipo_rentabilidade', 30);
            $table->decimal('valor_taxa', 8, 4);
            $table->decimal('taxa_cdi_anual', 8, 4)->nullable();
            $table->string('tipo_liquidez', 20);
            $table->boolean('isento_imposto')->default(false);

            $table->decimal('aporte_inicial', 15, 2);
            $table->decimal('aporte_mensal', 15, 2)->default(0);
            $table->unsignedBigInteger('prazo_dias');

            $table->decimal('total_investimento', 15, 2)->default(0);
            $table->decimal('total_bruto', 15, 2);
            $table->decimal('valor_impostos', 15, 2);
            $table->decimal('total_liquido', 15, 2);

            $table->timestamps();

            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulacoes');
    }
};
