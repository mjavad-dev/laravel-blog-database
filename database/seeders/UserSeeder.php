<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Fixed admin account for development.
        User::factory()->create([
            'name'     => 'Admin',
            'email'    => 'admin@blog.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Fixed author account.
        User::factory()->create([
            'name'     => 'Loqman Avand',
            'email'    => 'author@blog.test',
            'password' => Hash::make('password'),
            'role'     => 'author',
        ]);

        // Random authors and regular users.
        User::factory(3)->author()->create();
        User::factory(10)->create();
    }
}
