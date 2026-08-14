<?php

namespace Tests\Feature;

use App\Models\Membro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_real_members_total(): void
    {
        $user = User::factory()->create();

        foreach (['ativo', 'inativo', 'transferido'] as $index => $status) {
            Membro::create([
                'nome_completo' => 'Membro '.($index + 1),
                'data_nascimento' => '1990-01-01',
                'email' => "membro{$index}@example.com",
                'telefone' => '71999999999',
                'status' => $status,
            ]);
        }

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-testid="total-members"', false)
            ->assertSee('>3</p>', false);
    }
}
