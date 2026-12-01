<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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

        $absensi = [
            ['budi@example.com', '2026-12-01', 'H'],
            ['budi@example.com', '2026-12-02', 'H'],
            ['budi@example.com', '2026-12-03', 'H'],
            ['siti@example.com', '2026-12-01', 'H'],
            ['siti@example.com', '2026-12-02', 'H'],
            ['siti@example.com', '2026-12-03', 'I'],
            ['agus@example.com', '2026-12-01', 'I'],
            ['agus@example.com', '2026-12-02', 'TK'],
            ['dewi@example.com', '2026-12-01', 'H'],
            ['rudi@example.com', '2026-12-01', 'TK'],
        ];

        foreach ($absensi as [$email, $tanggal, $status]) {
            DB::table('absensi')->insert([
                'user_id' => User::where('email', $email)->value('id'),
                'tanggal' => $tanggal,
                'status' => $status,
            ]);
        }
    }
}
