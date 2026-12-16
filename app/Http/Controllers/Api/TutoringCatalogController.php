<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\models\TutoringClass;
use App\models\TutoringGrade;
use App\models\TutoringSubject;
use App\models\VnProvince;
use App\models\VnWard;
use Illuminate\Http\Request;

class TutoringCatalogController extends Controller
{
    public function options()
    {
        return response()->json([
            'grades' => TutoringGrade::query()->orderBy('sort')->orderBy('name')->get(),
            'subjects' => TutoringSubject::query()->orderBy('sort')->orderBy('name')->get(),
            'provinces' => VnProvince::query()->orderBy('sort')->get(['code', 'full_name']),
            'message' => 'success',
        ]);
    }

    public function wards($code)
    {
        $code = preg_replace('/\D/', '', (string) $code);
        $wards = VnWard::query()
            ->where('province_code', $code)
            ->orderBy('name')
            ->get(['code', 'name']);

        return response()->json(['wards' => $wards, 'message' => 'success']);
    }

    public function listGrades()
    {
        $data = TutoringGrade::query()->withCount('subjects')->orderBy('sort')->orderBy('name')->get();

        return response()->json(['data' => $data, 'message' => 'success']);
    }

    public function saveGrade(Request $request)
    {
        $id = (int) $request->input('id');
        if ($id < 1) {
            $id = null;
        }
        $nameRule = 'required|string|max:120|unique:tutoring_grades,name';
        if ($id) {
            $nameRule .= ',' . $id;
        }

        $this->validate($request, [
            'name' => $nameRule,
            'sort' => 'nullable|integer|min:0|max:999',
            'status' => 'required|in:0,1',
        ]);

        $grade = $id ? TutoringGrade::find($id) : new TutoringGrade();
        if (!$grade) {
            return response()->json(['message' => 'Không tìm thấy lớp'], 404);
        }

        $grade->name = trim($request->name);
        $grade->sort = (int) $request->input('sort', 0);
        $grade->status = (int) $request->status;
        $grade->save();

        return response()->json(['data' => $grade, 'message' => 'success']);
    }

    public function deleteGrade($id)
    {
        $grade = TutoringGrade::find($id);
        if (!$grade) {
            return response()->json(['message' => 'Không tìm thấy lớp'], 404);
        }
        if ($grade->subjects()->exists() || TutoringClass::where('grade_id', $grade->id)->exists()) {
            return response()->json(['message' => 'Lớp này đang có môn học hoặc lớp gia sư, không thể xóa'], 422);
        }
        $grade->delete();

        return response()->json(['message' => 'Delete Success']);
    }

    public function listSubjects()
    {
        $data = TutoringSubject::query()
            ->with('gradeLevel:id,name')
            ->orderBy('grade_id')
            ->orderBy('sort')
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $data, 'message' => 'success']);
    }

    public function saveSubject(Request $request)
    {
        $id = (int) $request->input('id');
        if ($id < 1) {
            $id = null;
        }

        $this->validate($request, [
            'grade_id' => 'required|integer|exists:tutoring_grades,id',
            'name' => 'required|string|max:120',
            'sort' => 'nullable|integer|min:0|max:999',
            'status' => 'required|in:0,1',
        ]);

        $duplicate = TutoringSubject::where('grade_id', $request->grade_id)
            ->where('name', trim($request->name))
            ->when($id, function ($query) use ($id) {
                $query->where('id', '!=', $id);
            })
            ->exists();
        if ($duplicate) {
            return response()->json(['message' => 'Môn học này đã có trong lớp đã chọn'], 422);
        }

        $subject = $id ? TutoringSubject::find($id) : new TutoringSubject();
        if (!$subject) {
            return response()->json(['message' => 'Không tìm thấy môn học'], 404);
        }

        $subject->grade_id = (int) $request->grade_id;
        $subject->name = trim($request->name);
        $subject->sort = (int) $request->input('sort', 0);
        $subject->status = (int) $request->status;
        $subject->save();

        $grade = TutoringGrade::find($subject->grade_id);
        if ($grade) {
            TutoringClass::where('subject_id', $subject->id)->update([
                'grade_id' => $grade->id,
                'subject_key' => $subject->name,
                'subject' => $subject->name . ' · ' . $grade->name,
            ]);
        }

        return response()->json(['data' => $subject, 'message' => 'success']);
    }

    public function deleteSubject($id)
    {
        $subject = TutoringSubject::find($id);
        if (!$subject) {
            return response()->json(['message' => 'Không tìm thấy môn học'], 404);
        }
        if (TutoringClass::where('subject_id', $subject->id)->exists()) {
            return response()->json(['message' => 'Môn học này đang được dùng ở danh sách lớp, không thể xóa'], 422);
        }
        $subject->delete();

        return response()->json(['message' => 'Delete Success']);
    }
}
