<?php

namespace App\Http\Controllers;

use App\Models\StudySpace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SpaceController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'wifi' => 'nullable|in:true,false',
            'power_outlet' => 'nullable|in:true,false',
            'group_friendly' => 'nullable|in:true,false',
            'max_cost' => 'nullable|integer|min:0',
            'capacity' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->first(),
            ], 400);
        }

        $spaces = StudySpace::query()
            ->when($request->search, fn($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->when($request->type, fn($q, $v) => $q->where('type', $v))
            ->when($request->noise, fn($q, $v) => $q->where('noise', $v))
            ->when($request->filled('wifi'), fn($q) => $q->where('wifi', $request->boolean('wifi')))
            ->when($request->filled('power_outlet'), fn($q) => $q->where('power_outlet', $request->boolean('power_outlet')))
            ->when($request->filled('group_friendly'), fn($q) => $q->where('group_friendly', $request->boolean('group_friendly')))
            ->when($request->filled('max_cost'), fn($q) => $q->where('cost_idr', '<=', $request->max_cost))
            ->when($request->filled('capacity'), fn($q) => $q->where('capacity', '>=', $request->capacity))
            ->when($request->filled('sort_by'), function ($q) use ($request) {
                $column = $request->sort_by === 'cost' ? 'cost_idr' : $request->sort_by;
                $direction = $request->input('order', 'asc');
                $q->orderBy($column, $direction);
            })
            ->get();

        return response()->json($spaces);
    }

    public function show($id)
    {
        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            return response()->json([
                'error' => 'ID tempat belajar tidak valid',
            ], 400);
        }

        $space = StudySpace::find($id);

        if (!$space) {
            return response()->json([
                'error' => 'Tempat belajar tidak ditemukan',
            ], 404);
        }

        return response()->json($space);
    }
}