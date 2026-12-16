<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\models\TutoringClass;
use App\models\TutoringGrade;
use App\models\TutoringSubject;
use App\models\VnProvince;
use App\models\VnWard;
use Illuminate\Http\Request;

class TutoringClassController extends Controller
{
    public function list(Request $request)
    {
        $keyword = trim((string) $request->keyword);
        $query = TutoringClass::query()->with(['gradeLevel', 'subjectItem'])->orderBy('id', 'desc');

        if ($keyword !== '') {
            $query->where(function ($builder) use ($keyword) {
                $builder->where('code', 'like', '%' . $keyword . '%')
                    ->orWhere('subject', 'like', '%' . $keyword . '%')
                    ->orWhere('province', 'like', '%' . $keyword . '%')
                    ->orWhere('ward', 'like', '%' . $keyword . '%')
                    ->orWhereHas('gradeLevel', function ($grade) use ($keyword) {
                        $grade->where('name', 'like', '%' . $keyword . '%');
                    })
                    ->orWhereHas('subjectItem', function ($subject) use ($keyword) {
                        $subject->where('name', 'like', '%' . $keyword . '%');
                    });
            });
        }

        return response()->json([
            'data' => $query->get(),
            'message' => 'success',
        ]);
    }

    public function edit($id)
    {
        $data = TutoringClass::with(['gradeLevel', 'subjectItem'])->find($id);
        if (!$data) {
            return response()->json(['message' => 'Không tìm thấy lớp'], 404);
        }

        return response()->json([
            'data' => $data,
            'message' => 'success',
        ]);
    }

    public function save(Request $request)
    {
        $id = (int) $request->input('id');
        if ($id < 1) {
            $id = null;
        }
        $codeRule = 'required|string|max:40|unique:tutoring_classes,code';
        if ($id) {
            $codeRule .= ',' . $id;
        }

        $online = (int) $request->input('is_online', 0) === 1;
        $rules = [
            'code' => $codeRule,
            'grade_id' => 'required|integer|exists:tutoring_grades,id',
            'subject_id' => 'required|integer|exists:tutoring_subjects,id',
            'address' => 'required|string|max:255',
            'schedule' => 'required|string|max:190',
            'fee' => 'required|integer|min:0',
            'tutor_type' => 'required|in:GV,SV',
            'commission' => 'required|integer|min:0|max:100',
            'status' => 'required|in:0,1',
            'zalo_url' => 'nullable|string|max:255',
        ];
        if (!$online) {
            $rules['province_code'] = 'required|string|size:2|exists:vn_provinces,code';
            $rules['ward_code'] = 'required|string|size:5|exists:vn_wards,code';
        }
        $this->validate($request, $rules);

        $grade = TutoringGrade::find($request->grade_id);
        $subject = TutoringSubject::where('id', $request->subject_id)
            ->where('grade_id', $request->grade_id)
            ->first();
        if (!$grade || !$subject) {
            return response()->json(['message' => 'Môn học không thuộc lớp đã chọn'], 422);
        }

        $class = $id ? TutoringClass::find($id) : new TutoringClass();
        if (!$class) {
            return response()->json(['message' => 'Không tìm thấy lớp'], 404);
        }

        $class->code = trim($request->code);
        $class->grade_id = $grade->id;
        $class->subject_id = $subject->id;
        $class->subject = $subject->name . ' · ' . $grade->name;
        $class->subject_key = $subject->name;
        if ($online) {
            $class->is_online = 1;
            $class->province_code = null;
            $class->ward_code = null;
            $class->province = 'Online';
            $class->ward = 'Toàn quốc';
        } else {
            $province = VnProvince::where('code', $request->province_code)->first();
            $ward = VnWard::where('code', $request->ward_code)
                ->where('province_code', $request->province_code)
                ->first();
            if (!$province || !$ward) {
                return response()->json(['message' => 'Xã không thuộc tỉnh đã chọn'], 422);
            }
            $class->is_online = 0;
            $class->province_code = $province->code;
            $class->ward_code = $ward->code;
            $class->province = $province->full_name;
            $class->ward = $ward->name;
        }
        $class->address = trim($request->address);
        $class->schedule = trim($request->schedule);
        $class->fee = (int) $request->fee;
        $class->tutor_type = $request->tutor_type;
        $class->commission = (int) $request->commission;
        $class->zalo_url = trim((string) $request->zalo_url) !== '' ? trim($request->zalo_url) : null;
        $class->status = (int) $request->status;
        $class->save();

        return response()->json([
            'data' => $class,
            'message' => 'success',
        ]);
    }

    public function delete($id)
    {
        $class = TutoringClass::find($id);
        if (!$class) {
            return response()->json(['message' => 'Không tìm thấy lớp'], 404);
        }
        $class->delete();

        return response()->json(['message' => 'Delete Success']);
    }
}
