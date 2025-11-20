<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        $role = Role::firstOrCreate(['name' => 'Customer']);

        $user = User::where('email', 'customer@example.com')->first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Customer Demo',
                'email' => 'customer@example.com',
                'password' => Hash::make('password'),
            ]);
        }

        $user->role()->associate($role);
        $user->save();
    }
}
