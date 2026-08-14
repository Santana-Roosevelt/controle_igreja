<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Executa a migration.
     */
    public function up(): void
    {
        Schema::create('membros', function (Blueprint $table) {
            $table->id();

            $table->string('nome_completo');

            $table->date('data_nascimento');

            $table->string('email')->unique();

            $table->string('telefone');

            $table->date('data_batismo')->nullable();

            $table->enum('status', [
                'ativo',
                'inativo',
                'transferido',
            ])->default('ativo');

            $table->timestamp('data_cadastro')->useCurrent();
        });
    }

    /**
     * Reverte a migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('membros');
    }
};