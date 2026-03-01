<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\User;
use App\Models\Matiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            [
                'name'       => 'Marie Dupont',
                'email'      => 'marie.dupont@ensias.ma',
                'speciality' => 'Algorithmique',
                'matieres'   => ['Algorithmique'],
            ],
            [
                'name'       => 'Jean Martin',
                'email'      => 'jean.martin@ensias.ma',
                'speciality' => 'Développement Web',
                'matieres'   => ['Développement Web'],
            ],
            [
                'name'       => 'Sophie Bernard',
                'email'      => 'sophie.bernard@ensias.ma',
                'speciality' => 'Base de données',
                'matieres'   => ['Base de données'],
            ],
            [
                'name'       => 'Pierre Leroy',
                'email'      => 'pierre.leroy@ensias.ma',
                'speciality' => 'Mathématiques',
                'matieres'   => ['Mathématiques', 'Algorithmique'],
            ],
            [
                'name'       => 'Isabelle Morel',
                'email'      => 'isabelle.morel@ensias.ma',
                'speciality' => 'Réseaux',
                'matieres'   => ['Réseaux'],
            ],
            [
                'name'       => 'Thomas Girard',
                'email'      => 'thomas.girard@ensias.ma',
                'speciality' => 'Intelligence Artificielle',
                'matieres'   => ['Intelligence Artificielle', 'Base de données'],
            ],
        ];

        foreach ($teachers as $data) {
            $matiereNames = $data['matieres'];
            unset($data['matieres']);

            // Create a user account for this teacher
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]);

            // Create the teacher and link to user
            $data['user_id'] = $user->id;
            $teacher = Teacher::create($data);

            $matiereIds = Matiere::whereIn('nom', $matiereNames)->pluck('id');
            $teacher->matieres()->attach($matiereIds);
        }
    }
}
