<?php

namespace App\Http\Controllers;

use App\Models\StudySpace;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    public function index() {
        $spaces = StudySpace::all();
        return response()->json($spaces);
    }
}
