<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $roleId = \Illuminate\Support\Facades\DB::table('roles')->where('slug', 'siswa')->value('id');

        $user = User::factory()->create([
            'nomor_induk' => 'SISWA-TEST-1',
            'role_id' => $roleId,
        ]);

        $response = $this->post('/login', [
            'nomor_induk' => 'SISWA-TEST-1',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('siswa.dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $roleId = \Illuminate\Support\Facades\DB::table('roles')->where('slug', 'siswa')->value('id');

        $user = User::factory()->create([
            'nomor_induk' => 'SISWA-TEST-2',
            'role_id' => $roleId,
        ]);

        $this->post('/login', [
            'nomor_induk' => 'SISWA-TEST-2',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $roleId = \Illuminate\Support\Facades\DB::table('roles')->where('slug', 'siswa')->value('id');

        $user = User::factory()->create([
            'nomor_induk' => 'SISWA-TEST-3',
            'role_id' => $roleId,
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
