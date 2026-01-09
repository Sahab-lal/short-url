<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('companies')->insert([
            ['id' => 1, 'name' => 'Sembark Tech'],
            ['id' => 2, 'name' => 'Ambed Tech'],
            ['id' => 3, 'name' => 'Nadcab Tech'],
        ]);
    }
}
