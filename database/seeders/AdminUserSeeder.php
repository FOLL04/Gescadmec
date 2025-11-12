<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //pour l'Administrateur par défaut
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@gesca.com',
            'password' => bcrypt('admin123'), // mot de passe haché
            'role' => 'admin', // rôle administrateur
            'created_at' => now(),
            'updated_at' => now(),
        ]);  

    }
}
