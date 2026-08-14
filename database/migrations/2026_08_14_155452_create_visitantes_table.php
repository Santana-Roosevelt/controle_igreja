<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitantes', function (Blueprint $table) {
            $table->id();

            $table->string('nome_completo');
            $table->string('telefone');

            $table->string('email')
                ->nullable()
                ->unique();

            $table->date('data_nascimento')
                ->nullable();

            $table->enum('sexo', [
                'masculino',
                'feminino',
            ])->nullable();

            $table->enum('estado_civil', [
                'solteiro',
                'casado',
                'divorciado',
                'viuvo',
            ])->nullable();

            $table->string('bairro')
                ->nullable();

            $table->date('data_visita');

            $table->string('quem_convidou')
                ->nullable();

            $table->enum('status_acompanhamento', [
                'pendente',
                'em_contato',
                'finalizado',
            ])->default('pendente');

            $table->boolean('decisao_cristo')
                ->default(false);

            $table->text('observacoes')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitantes');
    }
};