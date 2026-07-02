<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $accounts = [
            ['Ada Admin',   'admin@school.test',   Role::ADMIN],
            ['Tim Teacher', 'teacher@school.test', Role::TEACHER],
            ['Sam Student', 'student@school.test', Role::STUDENT],
            ['Pat Parent',  'parent@school.test',  Role::PARENT],
        ];

        foreach ($accounts as [$name, $email, $roleName]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'role_id' => Role::where('name', $roleName)->value('id'),
                ]
            );
        }

        $this->call(DemoDataSeeder::class);
    }
}
