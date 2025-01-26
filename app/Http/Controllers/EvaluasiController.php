<?php

namespace App\Http\Controllers;

use App\Models\Evaluasi;
use Illuminate\Http\Request;

class EvaluasiController extends Controller
{
    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;
        $evaluasi = Evaluasi::where('kriteria_id', $kriteriaId)->get();
        return view('pages.kriteria.evaluasi', compact('evaluasi'));
    }
} 