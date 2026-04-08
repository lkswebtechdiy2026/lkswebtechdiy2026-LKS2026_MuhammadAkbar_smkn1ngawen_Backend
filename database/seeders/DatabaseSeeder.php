<?php

namespace Database\Seeders;

use App\Http\Controllers\PengajuanController;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@admin.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Analyst User',
                'email' => 'analyst@analyst.com',
                'role' => 'analyst',
            ],
            [
                'name' => 'Applicant User',
                'email' => 'applicant@applicant.com',
                'role' => 'applicant',
            ],
            [
                'name' => 'Verifier User',
                'email' => 'verifier@verifier.com',
                'role' => 'verifier',
            ],
            [
                'name' => 'Manager User',
                'email' => 'manager@manager.com',
                'role' => 'manager',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name'     => $userData['name'],
                    'password' => Hash::make('password'), 
                    'role'     => $userData['role'],
                ]
            );
        }


    }
}
