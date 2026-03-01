<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('classes')->insert([
            ['nom' => 'Informatique L1', 'niveau' => 'Bac+1', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Informatique L2', 'niveau' => 'Bac+2', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Informatique L3', 'niveau' => 'Bac+3', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Data Science L1', 'niveau' => 'Bac+1', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Data Science L2', 'niveau' => 'Bac+2', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
