<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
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
        $timPenyusuns = PenetapanTimPenyusun::where('periode_id', session()->get('periode_id'))
            ->with('kriteria', 'createdBy', 'updatedBy')
            ->paginate(5);
        return view('penetapan_tim_penyusun.index', compact('timPenyusuns'));
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('query');

        // Menggunakan paginasi dengan pencarian
        $timPenyusuns = PenetapanTimPenyusun::where('periode_id', session()->get('periode_id'))
            ->orWhere('nama_PIC', 'like', "%$searchTerm%")
            ->orWhere('createdBy', 'like', "%$searchTerm%")
            ->orWhere('updatedBy', 'like', "%$searchTerm%")
            ->orWhere('kriteria', 'like', "%$searchTerm%")
            ->with('kriteria')
            ->paginate(5);  // Tentukan jumlah item per halaman

        // Return hanya body tabel
        return view('penetapan_tim_penyusun.partial_table_penetapan', compact('penetapan_tim_penyusun'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $allKriterias = Kriteria::all();
        return view('penetapan_tim_penyusun.form_penetapan', compact('allKriterias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_PIC' => 'required|string|max:255',
            'kriteria_id' => 'required|exists:kriterias,id',
            'surat_tugas' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if (!session()->has('periode_id')) {
            return redirect()->route('dashboard')->with('warning', 'Silahkan pilih periode terlebih dahulu.');
        }

        if (!Storage::disk('public')->exists('surat_tugas')) {
            Storage::disk('public')->makeDirectory('surat_tugas');
        }

        $path = $request->file('surat_tugas')->store('surat_tugas', 'public');

        PenetapanTimPenyusun::create([
            'nama_PIC' => $validatedData['nama_PIC'],
            'kriteria_id' => $validatedData['kriteria_id'],
            'surat_tugas' => $path,
            'periode_id' => session()->get('periode_id'),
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
        $allKriterias = Kriteria::all();
        return view('penetapan_tim_penyusun.form_penetapan', ['tim' => $penetapanTimPenyusun, 'allKriterias' => $allKriterias]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PenetapanTimPenyusun $penetapanTimPenyusun)
    {
        try {
            $validatedData = $request->validate([
                'nama_PIC' => 'required|string|max:255',
                'kriteria_id' => 'required|string',
                'surat_tugas' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            ]);

            if ($request->hasFile('surat_tugas')) {
                // Hapus file lama jika ada
                if ($penetapanTimPenyusun->surat_tugas) {
                    $isDeleted = Storage::delete($penetapanTimPenyusun->surat_tugas);
                    if (!$isDeleted) {
                        // Tangani jika file gagal dihapus
                        return redirect()->back()->with('error', 'Penghapusan file gagal.');
                    }
                }
                // Simpan file baru
                $validatedData['surat_tugas'] = $request->file('surat_tugas')->store('surat_tugas');
            } else {
                // Jika tidak ada file yang diunggah, gunakan path file yang lama
                $validatedData['surat_tugas'] = $penetapanTimPenyusun->surat_tugas;
            }

            // Update model
            $penetapanTimPenyusun->update([
                'nama_PIC' => $validatedData['nama_PIC'],
                'kriteria_id' => $validatedData['kriteria_id'],
                'surat_tugas' => $validatedData['surat_tugas'],
            ]);

            \Log::info($request);
            \Log::info($penetapanTimPenyusun->nama);

            return redirect()->route('penetapan_tim_penyusun.index')->with('success', 'Data berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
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
