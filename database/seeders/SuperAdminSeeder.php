<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // ensure role exists
        $role = Role::firstOrCreate(['name' => 'Super Admin']);

        // create or find super admin user
        $email = 'superadmin@example.com';
        $user = User::where('email', $email)->first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Super Admin',
                'email' => $email,
            ]);
        }

        // associate role
        $user->role()->associate($role);
        $user->save();
    }
}
