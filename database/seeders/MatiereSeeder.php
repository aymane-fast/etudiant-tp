<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatiereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('matieres')->insert([
            ['nom' => 'Algorithmique',           'coefficient' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Développement Web',        'coefficient' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Base de données',          'coefficient' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Mathématiques',            'coefficient' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Réseaux',                  'coefficient' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Intelligence Artificielle','coefficient' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
