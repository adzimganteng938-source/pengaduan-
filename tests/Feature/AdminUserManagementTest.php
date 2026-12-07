<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_are_displayed(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($admin)->get(route('admin.pengguna'));

        $response->assertOk()->assertSee($admin->email)->assertDontSee($user->email);
    }

    public function test_admin_can_update_name_and_divisi(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patchJson(route('admin.pengguna.update', $admin), ['field' => 'name', 'value' => 'Admin Baru'])
            ->assertOk();

        $this->actingAs($admin)
            ->patchJson(route('admin.pengguna.update', $admin), ['field' => 'divisi', 'value' => 'Biro Teknologi'])
            ->assertOk();

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'name' => 'Admin Baru', 'divisi' => 'Biro Teknologi']);
    }

    public function test_non_admin_cannot_access_admin_users_page(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('admin.pengguna'))->assertRedirect(route('cardpengaduan'));
    }
}
