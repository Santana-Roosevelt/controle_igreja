<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembrosTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_members_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('membros.index'))
            ->assertOk()
            ->assertSee('Membros cadastrados');
    }
}
