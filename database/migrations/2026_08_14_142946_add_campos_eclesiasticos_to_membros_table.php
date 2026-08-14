<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membros', function (Blueprint $table) {

            $table->enum('estado_civil', [
                'solteiro',
                'casado',
                'viuvo',
                'divorciado',
            ])->nullable();

            $table->enum('sexo', [
                'masculino',
                'feminino',
            ])->nullable();

            $table->string('cargo_eclesiastico')->nullable();

            $table->date('data_conversao')->nullable();

            $table->string('bairro')->nullable();

            $table->text('observacoes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('membros', function (Blueprint $table) {
            $table->dropColumn([
                'estado_civil',
                'sexo',
                'cargo_eclesiastico',
                'data_conversao',
                'bairro',
                'observacoes',
            ]);
        });
    }
};