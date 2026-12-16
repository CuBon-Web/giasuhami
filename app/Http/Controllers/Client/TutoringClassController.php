<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\models\TutoringClass;
use App\models\TutoringGrade;
use App\models\TutoringSubject;
use App\models\VnProvince;
use App\models\VnWard;

class TutoringClassController extends Controller
{
    public function index()
    {
        $classes = TutoringClass::query()
            ->with(['gradeLevel', 'subjectItem'])
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->get();

        $provinces = VnProvince::query()->orderBy('sort')->get();
        $gradeIds = $classes->pluck('grade_id')->filter()->unique()->values();
        $subjectIds = $classes->pluck('subject_id')->filter()->unique()->values();
        $grades = TutoringGrade::query()
            ->whereIn('id', $gradeIds)
            ->orderBy('sort')
            ->orderBy('name')
            ->get();
        $subjects = TutoringSubject::query()
            ->whereIn('id', $subjectIds)
            ->orderBy('sort')
            ->orderBy('name')
            ->get()
            ->groupBy('grade_id');

        return view('classes.list', compact('classes', 'provinces', 'grades', 'subjects'));
    }

    public function wards($code)
    {
        $code = preg_replace('/\D/', '', (string) $code);
        $wards = VnWard::query()
            ->where('province_code', $code)
            ->orderBy('name')
            ->get(['code', 'name']);

        return response()->json(['wards' => $wards]);
    }
}
