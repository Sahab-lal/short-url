<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement("
            INSERT INTO users (company_id, name, email, password, role_id, created_at, updated_at)
            VALUES (
                NULL,
                'Super Admin',
                'superadmin@gmail.com',
                '".Hash::make('admin123')."',
                1,
                CURRENT_TIMESTAMP,
                CURRENT_TIMESTAMP
            )
        ");

    }
}
