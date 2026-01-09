<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            // ================== Sembark Tech ==================
            [
                'company_id' => 1,
                'role_id' => 2, // Admin
                'name' => 'Amit Sharma',
                'email' => 'amit.sharma@sembarktech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'role_id' => 2, // Admin
                'name' => 'Neha Verma',
                'email' => 'neha.verma@sembarktech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'role_id' => 3, // Member
                'name' => 'Rahul Mehta',
                'email' => 'rahul.mehta@sembarktech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'role_id' => 3, // Member
                'name' => 'Priya Singh',
                'email' => 'priya.singh@sembarktech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ================== Ambed Tech ==================
            [
                'company_id' => 2,
                'role_id' => 2,
                'name' => 'Rohit Gupta',
                'email' => 'rohit.gupta@ambedtech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 2,
                'role_id' => 2,
                'name' => 'Kavita Joshi',
                'email' => 'kavita.joshi@ambedtech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 2,
                'role_id' => 3,
                'name' => 'Suresh Patel',
                'email' => 'suresh.patel@ambedtech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 2,
                'role_id' => 3,
                'name' => 'Anjali Desai',
                'email' => 'anjali.desai@ambedtech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ================== Nadcab Tech ==================
            [
                'company_id' => 3,
                'role_id' => 2,
                'name' => 'Vikram Malhotra',
                'email' => 'vikram.malhotra@nadcabtech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 3,
                'role_id' => 2,
                'name' => 'Pooja Nair',
                'email' => 'pooja.nair@nadcabtech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 3,
                'role_id' => 3,
                'name' => 'Arjun Rao',
                'email' => 'arjun.rao@nadcabtech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 3,
                'role_id' => 3,
                'name' => 'Sneha Kulkarni',
                'email' => 'sneha.kulkarni@nadcabtech.com',
                'password' => Hash::make('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
