<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function savePeriode(Request $request)
    {
        $request->validate([
            'periode' => 'required|string|max:255',
        ]);

        $periode = Periode::firstOrCreate(
            ['periode' => $request->periode],
            ['periode' => $request->periode]
        );

        session(['periode' => $periode->periode, 'periode_id' => $periode->id]);

        \Log::info($request->session()->get('periode'));

        return response()->json(['success' => true]);
    }
}
