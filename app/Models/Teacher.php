<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'speciality',
        'user_id',
    ];

    public function matieres()
    {
        return $this->belongsToMany(Matiere::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
