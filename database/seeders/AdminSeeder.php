<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // ensure role name matches RoleSeeder ('Admin')
        $role = Role::firstOrCreate(['name' => 'Admin']);

        $user = User::where('email', 'admin@example.com')->first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
            ]);
        }

        $user->role()->associate($role);
        $user->save();
    }
}
