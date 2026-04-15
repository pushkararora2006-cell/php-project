<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'roll_no' => 'ADMIN',
            'password' => Hash::make('admin1234'),
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        User::factory()->create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'roll_no' => 'STU001',
            'password' => Hash::make('student1234'),
        ]);
    }
}
