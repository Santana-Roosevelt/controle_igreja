<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visitantes', function (Blueprint $table) {
            $table->foreignId('membro_id')
                ->nullable()
                ->unique()
                ->constrained('membros')
                ->nullOnDelete();

            $table->timestamp('convertido_em')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('visitantes', function (Blueprint $table) {
            $table->dropForeign(['membro_id']);

            $table->dropColumn([
                'membro_id',
                'convertido_em',
            ]);
        });
    }
};