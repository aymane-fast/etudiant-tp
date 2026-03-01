<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Student;
use App\Models\User;
use App\Models\Matiere;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $matieres = Matiere::all();

        // Create specific test student: Ahmed Bennani
        $ahmed = Student::create([
            'nom' => 'Bennani',
            'prenom' => 'Ahmed',
            'email' => 'ahmed.bennani@ensias.ma',
            'age' => 21,
            'classe_id' => 1, // 2IIR
        ]);

        $ahmedUser = User::create([
            'name' => 'Ahmed Bennani',
            'email' => 'ahmed.bennani@ensias.ma',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        $ahmed->update(['user_id' => $ahmedUser->id]);

        // Attach matieres with good grades for Ahmed
        $ahmedPivot = $matieres->mapWithKeys(function ($matiere) {
            return [$matiere->id => ['note' => fake()->randomFloat(2, 12, 18)]];
        })->toArray();
        $ahmed->matieres()->attach($ahmedPivot);

        // Create 7 additional random students (total 8 students)
        Student::factory()->count(7)->create()->each(function (Student $student) use ($matieres) {
            // Create a user account for this student
            $user = User::create([
                'name' => $student->nom . ' ' . $student->prenom,
                'email' => $student->email,
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);

            // Link the student to the user
            $student->update(['user_id' => $user->id]);

            // Attach every matiere with a random note between 5 and 20
            $pivot = $matieres->mapWithKeys(function ($matiere) {
                return [$matiere->id => ['note' => fake()->randomFloat(2, 5, 20)]];
            })->toArray();

            $student->matieres()->attach($pivot);
        });
    }
}
