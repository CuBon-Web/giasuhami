<?php

namespace App\Http\Controllers\Api\Website;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\website\AboutHighlight;

class AboutHighlightController extends Controller
{
    public function createOrUpdate(Request $request)
    {
        if ($request->data) {
            AboutHighlight::truncate();
            foreach ($request->data as $index => $value) {
                AboutHighlight::create([
                    'title' => $value['title'] ?? '',
                    'description' => $value['description'] ?? '',
                    'sort' => $index + 1,
                    'status' => $value['status'] ?? 1,
                ]);
            }
        }

        return response()->json(['message' => 'success'], 200);
    }

    public function list()
    {
        $data = AboutHighlight::orderBy('sort')->orderBy('id')->get();

        return response()->json(['message' => 'success', 'data' => $data], 200);
    }
}
