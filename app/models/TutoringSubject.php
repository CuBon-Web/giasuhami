<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class TutoringSubject extends Model
{
    protected $table = 'tutoring_subjects';

    protected $fillable = ['grade_id', 'name', 'sort', 'status'];

    public function gradeLevel()
    {
        return $this->belongsTo(TutoringGrade::class, 'grade_id');
    }
}
