<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'adminsmkmaulanahasanudin@gmail.com',
            'password' => bcrypt('smkmaulana123'),
            'role' => 'admin',
            'email_verified_at' => now(),

            
        ]);
         \App\Models\User::create([
            'name' => 'Kepsek',
            'email' => 'kepseksmkmaulanahasanudin@gmail.com',
            'password' => bcrypt('smkmaulana12345'),
            'role' => 'kepsek',
            'email_verified_at' => now(),

            
        ]);
    }
}
