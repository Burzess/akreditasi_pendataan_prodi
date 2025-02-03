<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\PembagianTugas;
use Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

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
        return view('pembagian_tugas.index');
    }

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $tugas = PembagianTugas::where('periode_id', $this->periodeId)
                    ->with('kriteria')
                    ->select(['id', 'nama_PIC', 'nama_anggota', 'kriteria_id']);

                return DataTables::of($tugas)
                    ->addIndexColumn()
                    ->addColumn('kriteria', function ($row) {
                        return 'C.' . $row->kriteria->id . ' ' . $row->kriteria->nama_kriteria;
                    })
                    ->addColumn('action', function ($row) {
                        return '
                        <a href="' . route('pembagian_tugas.edit', $row->id) . '" class="btn btn-warning btn-sm">Edit</a>
                        <form action="' . route('pembagian_tugas.destroy', $row->id) . '" method="POST" class="d-inline">
                            ' . csrf_field() . '
                            ' . method_field("DELETE") . '
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus?\')">Hapus</button>
                        </form>
                    ';
                    })
                    ->rawColumns(['action'])
                    ->filterColumn('kriteria', function ($query, $keyword) {
                        $query->whereHas('kriteria', function ($q) use ($keyword) {
                            $q->where('nama_kriteria', 'LIKE', "%$keyword%");
                        });
                    })
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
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
        ], [
            'nama_PIC.required' => 'Nama PIC harus diisi.',
            'nama_PIC.max' => 'Nama PIC tidak boleh lebih dari 255 karakter.',
            'nama_anggota.required' => 'Nama Anggota harus diisi.',
            'nama_anggota.max' => 'Nama Anggota tidak boleh lebih dari 255 karakter.',
            'kriteria_id.required' => 'Kriteria ID harus diisi.',
            'kriteria_id.exists' => 'Kriteria tidak valid.',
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
        ], [
            'nama_PIC.required' => 'Nama PIC harus diisi.',
            'nama_PIC.max' => 'Nama PIC tidak boleh lebih dari 255 karakter.',
            'nama_anggota.required' => 'Nama Anggota harus diisi.',
            'nama_anggota.max' => 'Nama Anggota tidak boleh lebih dari 255 karakter.',
            'kriteria_id.required' => 'Kriteria ID harus diisi.',
            'kriteria_id.exists' => 'Kriteria tidak valid.',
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
