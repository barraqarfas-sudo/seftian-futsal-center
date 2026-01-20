<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FutsalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat User
        $user = \App\Models\User::create([
            'name' => 'Seftian',
            'email' => 'seftian@gmail.com',
            'password' => bcrypt('password'), // password default
            'nomor_telepon' => '08123456789',
        ]);
    }
}
