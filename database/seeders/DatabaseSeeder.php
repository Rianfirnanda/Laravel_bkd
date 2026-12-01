<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $users = [
            ['Budi Santoso', 'budi@example.com', 'admin'],
            ['Siti Aminah', 'siti@example.com', 'operator'],
            ['Agus Pratama', 'agus@example.com', 'operator'],
            ['Dewi Lestari', 'dewi@example.com', 'user'],
            ['Rudi Hartono', 'rudi@example.com', 'user'],
            ['Nur Hidayah', 'nur@example.com', 'user'],
        ];

        foreach ($users as [$name, $email, $role]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'role' => $role,
            ]);
        }
    }
}
