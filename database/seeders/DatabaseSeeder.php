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
        // Akun Guru Dummy
        User::create([
            'name' => 'Pak Guru Test',
            'email' => 'guru@test.com',
            'password' => Hash::make('123456'),
            'role' => 'teacher',
        ]);

        // Akun Murid Dummy
        User::create([
            'name' => 'Siswa Test',
            'email' => 'murid@test.com',
            'password' => Hash::make('123456'),
            'role' => 'student',
        ]);
    }
}
