<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\PembagianTugas;
use App\Models\PenetapanTimPenyusun;
use Cache;
use Exception;
use Illuminate\Http\Request;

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
        $tasks = PembagianTugas::where('periode_id', $this->periodeId)->with('pic')->get();
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        $pic = PenetapanTimPenyusun::where('periode_id', $this->periodeId)->get();

        return view('pages.pembagian_tugas.index', compact('tasks', 'pic', 'allKriterias'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'PIC' => 'required|exists:penetapan_tim_penyusuns,id',
            'nama_anggota' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:255',
            'kriteria_id' => 'required|exists:kriterias,id',
        ], [
            'PIC.exists' => 'Silahkan pilih PIC yang tersedia.',
            'nama_anggota.required' => 'Nama Anggota harus diisi.',
            'nama_anggota.max' => 'Nama Anggota tidak boleh lebih dari 255 karakter.',
            'kriteria_id.required' => 'Silahkan pilih kriteria yang tersedia',
            'kriteria_id.exists' => 'Silahkan pilih kriteria yang tersedia.',
        ]);

        PembagianTugas::create([
            'periode_id' => $this->periodeId,
            'PIC' => $validatedData['PIC'],
            'nama_anggota' => $validatedData['nama_anggota'],
            'deskripsi' => $validatedData['deskripsi'],
            'kriteria_id' => $validatedData['kriteria_id'],
        ]);

        return redirect()->route('pembagian_tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function update(Request $request, PembagianTugas $pembagian_tugas)
    {
        $request->validate([
            'PIC' => 'required|exists:penetapan_tim_penyusuns,id',
            'nama_anggota' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:255',
            'kriteria_id' => 'required|exists:kriterias,id',
        ], [
            'PIC.exists' => 'Silahkan pilih PIC yang tersedia.',
            'nama_anggota.required' => 'Nama Anggota harus diisi.',
            'nama_anggota.max' => 'Nama Anggota tidak boleh lebih dari 255 karakter.',
            'kriteria_id.required' => 'Kriteria ID harus diisi.',
            'kriteria_id.exists' => 'Kriteria tidak valid.',
        ]);

        $pembagian_tugas->update([
            'PIC' => $request->PIC,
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
