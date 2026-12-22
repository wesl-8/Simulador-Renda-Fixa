<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simulacoes', function (Blueprint $table) {
            if (! Schema::hasColumn('simulacoes', 'total_investido')) {
                $table->decimal('total_investido', 14, 2)->default(0);
            }
            if (! Schema::hasColumn('simulacoes', 'total_bruto')) {
                $table->decimal('total_bruto', 14, 2)->default(0);
            }
            if (! Schema::hasColumn('simulacoes', 'valor_impostos')) {
                $table->decimal('valor_impostos', 14, 2)->default(0);
            }
            if (! Schema::hasColumn('simulacoes', 'total_liquido')) {
                $table->decimal('total_liquido', 14, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('simulacoes', function (Blueprint $table) {
            $table->dropColumn([
                'total_investido',
                'total_bruto',
                'valor_impostos',
                'total_liquido',
            ]);
        });
    }
};