<?php

namespace App\Http\Controllers;

use App\Models\PenetapanTimPenyusun;
use Illuminate\Http\Request;

class PenetapanTimPenyusunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $timPenyusuns = PenetapanTimPenyusun::all();
        return view('penetapan_tim_penyusun.index', compact('timPenyusuns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('penetapan_tim_penyusun.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_PIC' => 'required|string|max:255',
            'surat_tugas' => 'required|file',
            'kriteria' => 'required|string',
        ]);

        // Upload file surat tugas
        $path = $request->file('surat_tugas')->store('surat_tugas');

        PenetapanTimPenyusun::create([
            'nama_PIC' => $request->nama_PIC,
            'surat_tugas' => $path,
            'kriteria' => $request->kriteria,
        ]);

        return redirect()->route('penetapan_tim_penyusun.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PenetapanTimPenyusun $penetapanTimPenyusun)
    {
        return view('penetapan_tim_penyusun.show', compact('penetapanTimPenyusun'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PenetapanTimPenyusun $penetapanTimPenyusun)
    {
        return view('penetapan_tim_penyusun.edit', compact('penetapanTimPenyusun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PenetapanTimPenyusun $penetapanTimPenyusun)
    {
        $request->validate([
            'nama_PIC' => 'required|string|max:255',
            'surat_tugas' => 'nullable|file',
            'kriteria' => 'required|string',
        ]);

        // Update file surat tugas jika ada file baru
        if ($request->hasFile('surat_tugas')) {
            $path = $request->file('surat_tugas')->store('surat_tugas');
            $penetapanTimPenyusun->surat_tugas = $path;
        }

        $penetapanTimPenyusun->update([
            'nama_PIC' => $request->nama_PIC,
            'kriteria' => $request->kriteria,
        ]);

        return redirect()->route('penetapan_tim_penyusun.index')->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PenetapanTimPenyusun $penetapanTimPenyusun)
    {
        $penetapanTimPenyusun->delete();
        return redirect()->route('penetapan_tim_penyusun.index')->with('success', 'Data berhasil dihapus.');
    }
}
