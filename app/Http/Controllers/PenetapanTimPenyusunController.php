<?php

namespace App\Http\Controllers;

use App\Models\PenetapanTimPenyusun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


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
        $validatedData = $request->validate([
            'nama_PIC' => 'required|string|max:255',
            'kriteria' => 'required|string|max:255',
            'surat_tugas' => 'required|file',
        ]);

        if (!Storage::disk('public')->exists('surat_tugas')) {
            Storage::disk('public')->makeDirectory('surat_tugas');
        }

        $path = $request->file('surat_tugas')->store('surat_tugas', 'public');

        PenetapanTimPenyusun::create([
            'nama_PIC' => $validatedData['nama_PIC'],
            'kriteria' => $validatedData['kriteria'],
            'surat_tugas' => $path,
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
        $validatedData = $request->validate([
            'nama_PIC' => 'required|string|max:255',
            'kriteria' => 'required|string',
            'surat_tugas' => 'nullable|file',
        ]);

        if ($request->hasFile('surat_tugas')) {
            if ($penetapanTimPenyusun->surat_tugas) {
                Storage::delete($penetapanTimPenyusun->surat_tugas);
            }
            $validatedData['surat_tugas'] = $request->file('surat_tugas')->store('surat_tugas');
        }

        $penetapanTimPenyusun->update([
            'nama_PIC' => $validatedData['nama_PIC'],
            'kriteria' => $validatedData['kriteria'],
            'surat_tugas' => $validatedData['surat_tugas'] ?? $penetapanTimPenyusun->surat_tugas,
            'updated_by' => auth()->id(),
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
