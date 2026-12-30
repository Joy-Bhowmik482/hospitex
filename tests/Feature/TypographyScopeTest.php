<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TypographyScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_keeps_its_original_typography_scope(): void
    {
        $user = $this->createActiveUser();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<body class="font-sans">', false)
            ->assertDontSee('<body class="font-sans hospitex-type">', false);
    }

    public function test_non_dashboard_pages_opt_into_the_shared_typography_scope(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<body class="auth-page hospitex-type">', false)
            ->assertSee('.hospitex-type [class*="text-3xl"]', false);

        $this->actingAs($this->createActiveUser())
            ->get(route('patients.index'))
            ->assertOk()
            ->assertSee('<body class="font-sans hospitex-type">', false);
    }

    private function createActiveUser(): User
    {
        return User::create([
            'name' => 'Typography Tester',
            'email' => 'typography@example.test',
            'password' => Hash::make('HospitexPass123!'),
            'is_active' => true,
        ]);
    }
}
