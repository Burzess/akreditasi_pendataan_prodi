<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\PembagianTugas;
use Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PembagianTugasController extends Controller
{
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembagian_tugas = PembagianTugas::where('periode_id', $this->periodeId)
            ->with('kriteria', 'createdBy', 'updatedBy')
            ->paginate(5);
        return view('pembagian_tugas.index', compact('pembagian_tugas'));
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('query');

        // Menggunakan paginasi dengan pencarian
        $pembagian_tugas = PembagianTugas::where('periode_id', $this->periodeId)
            ->where('nama_PIC', 'like', "%$searchTerm%")
            ->orWhere('nama_anggota', 'like', "%$searchTerm%")
            ->orWhere('kriteria_tugas', 'like', "%$searchTerm%")
            ->with('kriteria', 'createdBy', 'updatedBy')
            ->paginate(5);  // Tentukan jumlah item per halaman

        // Return hanya body tabel
        return view('pembagian_tugas.partial_table', compact('pembagian_tugas'));
    }


    public function create()
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        return view('pembagian_tugas.form', compact('allKriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_PIC' => 'required|string|max:255',
            'nama_anggota' => 'required|string|max:255',
            'kriteria_id' => 'required|exists:kriterias,id',
        ]);

        PembagianTugas::create([
            'periode_id' => $this->periodeId,
            'nama_PIC' => $request->nama_PIC,
            'nama_anggota' => $request->nama_anggota,
            'kriteria_id' => $request->kriteria_id,
        ]);

        return redirect()->route('pembagian_tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(PembagianTugas $pembagian_tugas)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        return view('pembagian_tugas.form', ['tugas' => $pembagian_tugas, 'allKriterias' => $allKriterias]);
    }

    public function update(Request $request, PembagianTugas $pembagian_tugas)
    {
        $request->validate([
            'nama_PIC' => 'required|string|max:255',
            'nama_anggota' => 'required|string|max:255',
            'kriteria_id' => 'required|exists:kriterias,id',
        ]);

        $pembagian_tugas->update([
            'nama_PIC' => $request->nama_PIC,
            'nama_anggota' => $request->nama_anggota,
            'kriteria_id' => $request->kriteria_id,
        ]);

        return redirect()->route('pembagian_tugas.index')->with('success', 'Tugas berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = PembagianTugas::findOrFail($id);
        $data->delete();

        return redirect()->route('pembagian_tugas.index')->with('success', 'Data berhasil dihapus.');
    }
}
