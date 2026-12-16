<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class TutoringGrade extends Model
{
    protected $table = 'tutoring_grades';

    protected $fillable = ['name', 'sort', 'status'];

    public function subjects()
    {
        return $this->hasMany(TutoringSubject::class, 'grade_id');
    }
}
