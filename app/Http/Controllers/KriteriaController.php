<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::all();
        return view('components.nav_kriteria', compact('kriterias'));
    }

    public function show($kriteria_id = null)
    {
        if (!$kriteria_id) {
            return redirect()->route('kriteria.show', 1);
        }
    
        $kriteria = Kriteria::where('id', $kriteria_id)->first();

        if (!$kriteria) {
            return redirect()->route('kriteria.show', 1);
        }
    
        $allKriterias = Kriteria::all();
    
        return view('pages.kriteria.index', compact('kriteria', 'allKriterias'));
    }
    

}