<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@appsika.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'no_hp' => '081234567890',
                'alamat' => 'Indonesia',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['username' => 'mandor'],
            [
                'name' => 'Mandor Proyek',
                'email' => 'mandor@appsika.com',
                'password' => Hash::make('mandor123'),
                'role' => 'mandor',
                'no_hp' => '081234567891',
                'alamat' => 'Indonesia',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
