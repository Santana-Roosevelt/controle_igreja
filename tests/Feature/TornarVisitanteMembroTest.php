<?php

namespace Tests\Feature;

use App\Models\Membro;
use App\Models\User;
use App\Models\Visitante;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TornarVisitanteMembroTest extends TestCase
{
    use RefreshDatabase;

    public function test_pessoas_diferentes_podem_compartilhar_email_ao_converter_visitante(): void
    {
        $user = User::factory()->create();

        Membro::create([
            'nome_completo' => 'Roosevelt Pinheiro',
            'data_nascimento' => '1980-01-01',
            'email' => 'familia@example.com',
            'telefone' => '11999999999',
            'status' => 'ativo',
        ]);

        $visitante = Visitante::create([
            'nome_completo' => 'Diego Silva Santos',
            'data_nascimento' => '1990-02-02',
            'email' => 'familia@example.com',
            'telefone' => '11888888888',
            'data_visita' => '2026-08-14',
        ]);

        $this->actingAs($user)
            ->post(route('visitantes.tornar-membro', $visitante))
            ->assertRedirect(route('visitantes.show', $visitante));

        $this->assertDatabaseCount('membros', 2);
        $this->assertNotNull($visitante->fresh()->membro_id);
    }
}
