<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // ensure role exists
        Role::create(['name' => 'admin']);
    }

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/admin/categories');
        $response->assertRedirect('/login');
    }

    public function test_non_admin_gets_403()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/admin/categories');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_routes()
    {
        $role = Role::where('name', 'admin')->first();
        $user = User::factory()->create();
        $user->role()->associate($role);
        $user->save();

        $this->actingAs($user);
        $response = $this->get('/admin/categories');
        $response->assertStatus(200);
    }
}
