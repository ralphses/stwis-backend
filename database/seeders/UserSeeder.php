<?php

namespace Database\Seeders;

use App\Models\User;
use App\Utils\Utils;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->create([
            'reference' => Str::uuid(),
            'name' => 'Admin User',
            'email' => 'admin@stwis.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '07012345679',
            'status' => Utils::USER_STATUS_ACTIVE,
            'role' => Utils::USER_ROLE_ADMIN,
            'address' => 'Jl. Raya Purworejo',
            'has_whatsapp_account' => true,
        ]);

        User::query()->create([
            'reference' => Str::uuid(),
            'name' => 'Super Admin User',
            'email' => 'eze.raph@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '07012345678',
            'status' => Utils::USER_STATUS_ACTIVE,
            'role' => Utils::USER_ROLE_SUPER_ADMIN,
            'address' => 'Jl. Raya Purworejo',
            'has_whatsapp_account' => true,
        ]);

        User::query()->create([
            'reference' => Str::uuid(),
            'name' => 'Mr Charles',
            'email' => 'charlesokoye144@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'phone' => '07012345610',
            'status' => Utils::USER_STATUS_ACTIVE,
            'role' => Utils::USER_ROLE_SUPER_ADMIN,
            'address' => 'Jl. Raya Purworejo',
            'has_whatsapp_account' => true,
        ]);
    }
}
