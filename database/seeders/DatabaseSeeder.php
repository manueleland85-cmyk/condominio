<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@voltmanager.it'],
            [
                'name' => 'Mario Rossi',
                'password' => Hash::make('admin123'),
                'role' => 'admin_modifica',
                'studio_name' => 'Rossi Elettrica s.r.l.',
                'phone' => '3331234567',
            ]
        );
    }
}
