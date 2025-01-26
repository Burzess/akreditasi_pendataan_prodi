<?php

namespace App\Http\Controllers;

use App\Models\Penetapan;
use Illuminate\Http\Request;

class PenetapanController extends Controller
{
    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;
        $penetapan = Penetapan::where('kriteria_id', $kriteriaId)->get();
        return view('pages.kriteria.penetapan', compact('penetapan'));
    }

    public function create()
    {
        return view('penetapan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'RENTRA' => 'required',
            'RENOP' => 'required',
            'SK' => 'required',
            'standar_mutu' => 'required',
            'kriteria_id' => 'required|exists:kriterias,id'
        ]);

        Penetapan::create($request->all());
        return redirect()->route('penetapan.index')->with('success', 'Penetapan berhasil ditambahkan.');
    }

    public function edit(Penetapan $penetapan)
    {
        return view('penetapan.edit', compact('penetapan'));
    }

    public function update(Request $request, Penetapan $penetapan)
    {
        $request->validate([
            'RENTRA' => 'required',
            'RENOP' => 'required',
            'SK' => 'required',
            'standar_mutu' => 'required',
            'kriteria_id' => 'required|exists:kriterias,id'
        ]);

        $penetapan->update($request->all());
        return redirect()->route('penetapan.index')->with('success', 'Penetapan berhasil diperbarui.');
    }

    public function destroy(Penetapan $penetapan)
    {
        $penetapan->delete();
        return redirect()->route('penetapan.index')->with('success', 'Penetapan berhasil dihapus.');
    }
} 