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
            $kriteria_id = 1;
        }

        $kriteria = Kriteria::find($kriteria_id);

        if (!$kriteria) {
            return view('pages.kriteria.not_found');
        }

        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });

        return view('pages.kriteria.index', compact('kriteria', 'allKriterias'));
    }

}