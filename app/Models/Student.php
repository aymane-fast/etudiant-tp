<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'age',
        'classe_id',
        'user_id',
    ];

    protected $dates = [
        'deleted_at',
    ];

    public function classe(){
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    public function matieres(){
        return $this->belongsToMany(Matiere::class)->withPivot('note')  ;
    }

    public function moyenne(){
        return $this->matieres()->avg('note');
    }

    public function getMention($moyenne = null)
    {
        $moyenne = $moyenne ?? $this->moyenne();
        
        if ($moyenne < 10) return 'Ajourné';
        if ($moyenne < 12) return 'Passable';
        if ($moyenne < 14) return 'Assez Bien';
        if ($moyenne < 16) return 'Bien';
        return 'Très Bien';
    }

    public function scopeAdmis($query)
    {
        return $query->whereHas('matieres', function($q){
            $q->where('note','>=',10);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}