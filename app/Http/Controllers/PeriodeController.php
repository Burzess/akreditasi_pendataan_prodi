<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function savePeriode(Request $request)
    {
        $request->validate([
            'periode' => 'required|string|max:255|format:Y-Y',
        ], [
            'periode.format' => 'Format periode harus sesuai dengan format tahun-tahun (contoh: 2020-2021).',
        ]);

        $periode = Periode::firstOrCreate(
            ['periode' => $request->periode],
            ['periode' => $request->periode]
        );

        session(['periode' => $periode->periode, 'periode_id' => $periode->id]);

        return response()->json(['success' => true]);
    }
}
