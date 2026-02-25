<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@attendance.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Créer employé de test
        $employeeUser = User::create([
            'name' => 'Jean Dupont',
            'email' => 'employee@attendance.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);

        Employee::create([
            'user_id' => $employeeUser->id,
            'matricule' => 'EMP001',
            'status' => 'active',
        ]);
    }
}
