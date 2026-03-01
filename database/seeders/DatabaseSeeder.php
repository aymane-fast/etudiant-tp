<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrateur ENSIAS',
            'email' => 'admin@ensias.ma',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->call([
            ClassSeeder::class,
            MatiereSeeder::class,
            StudentSeeder::class,
            TeacherSeeder::class,
        ]);
    }
}
