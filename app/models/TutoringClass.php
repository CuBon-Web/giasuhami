<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class TutoringClass extends Model
{
    protected $table = 'tutoring_classes';

    protected $fillable = [
        'code',
        'subject',
        'subject_key',
        'grade_id',
        'subject_id',
        'province',
        'ward',
        'province_code',
        'ward_code',
        'is_online',
        'address',
        'schedule',
        'fee',
        'tutor_type',
        'commission',
        'zalo_url',
        'status',
    ];

    public function gradeLevel()
    {
        return $this->belongsTo(TutoringGrade::class, 'grade_id');
    }

    public function subjectItem()
    {
        return $this->belongsTo(TutoringSubject::class, 'subject_id');
    }
}
