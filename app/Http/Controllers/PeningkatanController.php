<?php

namespace App\Http\Controllers;

use App\Models\Peningkatan;
use Illuminate\Http\Request;

class PeningkatanController extends Controller
{
    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;
        $peningkatan = Peningkatan::where('kriteria_id', $kriteriaId)->get();
        return view('pages.kriteria.peningkatan', compact('peningkatan'));
    }

}