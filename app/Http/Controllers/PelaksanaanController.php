<?php

namespace App\Http\Controllers;

use App\Models\Pelaksanaan;
use Illuminate\Http\Request;

class PelaksanaanController extends Controller
{
    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;
        $pelaksanaan = Pelaksanaan::where('kriteria_id', $kriteriaId)->get();
        return view('pages.kriteria.pelaksanaan', compact('pelaksanaan'));
    }
} 