<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'radoiflorin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Canabis))&1'),
                'locale' => 'ro',
                'timezone' => 'Europe/Bucharest',
                'is_admin' => true,
            ]
        );
    }
}
