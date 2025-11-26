<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        DB::table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@demo.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Sekolah
        DB::table('users')->insert([
            'name' => 'SMAN 1 Jambi',
            'email' => 'sman1@demo.com',
            'password' => Hash::make('password'),
            'role' => 'sekolah'
        ]);
    }
}