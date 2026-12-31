<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database (idempoten).
     */
    public function run(): void
    {
        $accounts = [
            // Akun uji utama sesuai PRD
            [
                'email' => 'admin@eventku.test',
                'name' => 'Admin EventKu',
                'role' => 'admin',
                'phone' => '081200000001',
            ],
            [
                'email' => 'user@eventku.test',
                'name' => 'User EventKu',
                'role' => 'user',
                'phone' => '081200000002',
            ],

            // Akun peserta dummy tambahan untuk variasi data pendaftaran
            [
                'email' => 'budi@eventku.test',
                'name' => 'Budi Santoso',
                'role' => 'user',
                'phone' => '081200000003',
            ],
            [
                'email' => 'siti@eventku.test',
                'name' => 'Siti Rahmawati',
                'role' => 'user',
                'phone' => '081200000004',
            ],
            [
                'email' => 'andi@eventku.test',
                'name' => 'Andi Pratama',
                'role' => 'user',
                'phone' => '081200000005',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'phone' => $account['phone'],
                    'password' => Hash::make('password123'),
                ],
            );
        }

        $this->call([
            CategorySeeder::class,
            EventSeeder::class,
            TicketSeeder::class,
            ParticipantSeeder::class,
        ]);
    }
}
