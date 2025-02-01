<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class KriteriaController extends Controller
{
    public function show($kriteria_id = null)
    {
        if (!$kriteria_id) {
            return redirect()->route('kriteria.show', 1);
        }

        $kriteria = Kriteria::where('id', $kriteria_id)->first();

        if (!$kriteria) {
            return redirect()->route('kriteria.show', 1);
        }

        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
    

        return view('pages.kriteria.index', compact('kriteria', 'allKriterias'));
    }

}