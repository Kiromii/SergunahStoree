<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'admin']);
    }

    protected function actingAsAdmin()
    {
        $role = Role::where('name', 'admin')->first();
        $user = User::factory()->create();
        $user->role()->associate($role);
        $user->save();
        return $this->actingAs($user);
    }

    public function test_admin_can_create_category()
    {
        $this->actingAsAdmin();

        $response = $this->post('/admin/categories', [
            'name' => 'Test Cat',
            'slug' => 'test-cat',
            'description' => 'desc',
        ]);

        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['slug' => 'test-cat']);
    }

    public function test_admin_can_update_category()
    {
        $this->actingAsAdmin();
        $cat = Category::create(['name' => 'A', 'slug' => 'a']);

        $response = $this->put('/admin/categories/' . $cat->id, [
            'name' => 'A Updated',
            'slug' => 'a-updated',
            'description' => 'new',
        ]);

        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['slug' => 'a-updated']);
    }

    public function test_admin_can_delete_category()
    {
        $this->actingAsAdmin();
        $cat = Category::create(['name' => 'ToDel', 'slug' => 'todel']);

        $response = $this->delete('/admin/categories/' . $cat->id);
        $response->assertRedirect();
        $this->assertDatabaseMissing('categories', ['slug' => 'todel']);
    }
}
