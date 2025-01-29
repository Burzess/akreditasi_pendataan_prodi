<?php

namespace App\Http\Controllers;

use App\Models\Pengendalian;
use Illuminate\Http\Request;

class PengendalianController extends Controller
{
    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;
        $pengendalian = Pengendalian::where('kriteria_id', $kriteriaId)->get();
        return view('pages.kriteria.pengendalian', compact('pengendalian'));
    }
} 