<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    protected $fillable = [
        'nom',
        'niveau',
    ];
    
    public function students(){
        return $this->hasMany(Student::class);
    }

    /**
     * Calculate the average grade for this class
     * by averaging all students' individual averages
     */
    public function classeAverage()
    {
        return $this->students()
            ->with('matieres')
            ->get()
            ->map(function ($student) {
                return $student->moyenne(); // Use the Student's moyenne() method
            })
            ->filter(function ($moyenne) {
                return $moyenne !== null; // Remove students with no grades
            })
            ->avg();
    }

    /**
     * Get the best class by average grade
     */
    public static function bestClasse()
    {
        return static::with('students.matieres')
            ->get()
            ->map(function ($classe) {
                $classe->average_grade = $classe->classeAverage();
                return $classe;
            })
            ->sortByDesc('average_grade')
            ->first();
    }
}
