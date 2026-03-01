<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    public function students(){
        return $this->belongsToMany(Student::class);
    }

    public function teachers(){
        return $this->belongsToMany(Teacher::class);
    }
}
