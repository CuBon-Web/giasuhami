<?php

namespace App\Http\Controllers\Api\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\website\AboutStat;

class AboutStatController extends Controller
{
    public function createOrUpdate(Request $request)
    {
        if ($request->data) {
            AboutStat::truncate();
            foreach ($request->data as $index => $value) {
                AboutStat::create([
                    'value' => $value['value'] ?? '',
                    'suffix' => $value['suffix'] ?? '',
                    'label' => $value['label'] ?? '',
                    'sort' => $index + 1,
                    'status' => $value['status'] ?? 1,
                ]);
            }
        }

        return response()->json(['message' => 'success'], 200);
    }

    public function list()
    {
        $data = AboutStat::orderBy('sort')->orderBy('id')->get();

        return response()->json(['message' => 'success', 'data' => $data], 200);
    }
}
