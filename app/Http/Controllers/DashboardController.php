<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index(){
        $user = auth()->user();
        
        // Admin dashboard - show all statistics
        if ($user->isAdmin()) {
            $totalStudents = Student::count();
            $totalClasses = Classe::count();
            $totalMatieres = Matiere::count();
            $totalTeachers = Teacher::count();
            
            $bestClass = Classe::bestClasse();
            $bestClassName = $bestClass ? $bestClass->nom : null;
            $bestClassAverage = $bestClass ? round($bestClass->average_grade, 2) : null;
            
            return view('dashboard.index', compact(
                'totalStudents',
                'totalClasses',
                'totalMatieres',
                'totalTeachers',
                'bestClassName',
                'bestClassAverage'
            ));
        }
        
        // Teacher dashboard - show their matieres and students
        if ($user->isTeacher()) {
            $teacher = $user->teacher;
            $matieres = $teacher->matieres;
            $studentIds = [];
            
            foreach ($matieres as $matiere) {
                $studentIds = array_merge($studentIds, $matiere->students->pluck('id')->toArray());
            }
            
            $studentIds = array_unique($studentIds);
            $students = Student::whereIn('id', $studentIds)->with('classe')->get();
            
            return view('dashboard.teacher', compact('teacher', 'matieres', 'students'));
        }
        
        // Student dashboard - show their grades
        if ($user->isStudent()) {
            $student = $user->student;
            $matieres = $student->matieres()->withPivot('note')->get();
            $totalNotes = 0;
            $totalCoefficients = 0;
            
            foreach ($matieres as $matiere) {
                $totalNotes += $matiere->pivot->note * $matiere->coefficient;
                $totalCoefficients += $matiere->coefficient;
            }
            
            $average = $totalCoefficients > 0 ? $totalNotes / $totalCoefficients : 0;
            
            return view('dashboard.student', compact('student', 'matieres', 'average'));
        }
        
        abort(403, 'Unauthorized action.');
    }
}