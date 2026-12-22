<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos_investimento', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('tipo_rentabilidade');
            $table->decimal('valor_taxa', 10, 4);
            $table->string('tipo_liquidez');
            $table->boolean('isento_imposto')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos_investimento');
    }
};