<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\PenetapanTimPenyusun;
use Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;


class PenetapanTimPenyusunController extends Controller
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
        $timPenyusuns = PenetapanTimPenyusun::where('periode_id', $this->periodeId)
            ->with('kriteria', 'createdBy', 'updatedBy')
            ->paginate(5);
        return view('penetapan_tim_penyusun.index', compact('timPenyusuns'));
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('query');

        // Menggunakan paginasi dengan pencarian
        $timPenyusuns = PenetapanTimPenyusun::where('periode_id', $this->periodeId)
            ->orWhere('nama_PIC', 'like', "%$searchTerm%")
            ->orWhere('createdBy', 'like', "%$searchTerm%")
            ->orWhere('updatedBy', 'like', "%$searchTerm%")
            ->orWhere('kriteria', 'like', "%$searchTerm%")
            ->with('kriteria', 'createdBy', 'updatedBy')
            ->paginate(5);  // Tentukan jumlah item per halaman

        // Return hanya body tabel
        return view('penetapan_tim_penyusun.partial_table_penetapan', compact('penetapan_tim_penyusun'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $allKriterias =  Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });;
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

        if (!Storage::disk('public')->exists('surat_tugas')) {
            Storage::disk('public')->makeDirectory('surat_tugas');
        }

        $path = $request->file('surat_tugas')->store('surat_tugas', 'public');

        PenetapanTimPenyusun::create([
            'nama_PIC' => $validatedData['nama_PIC'],
            'kriteria_id' => $validatedData['kriteria_id'],
            'surat_tugas' => $path,
            'periode_id' => $this->periodeId,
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
                'kriteria_id' => 'required|integer',
                'surat_tugas' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            ]);
            if ($request->hasFile('surat_tugas')) {
                if ($penetapanTimPenyusun->surat_tugas) {
                    Storage::delete($penetapanTimPenyusun->surat_tugas);
                }
                $validatedData['surat_tugas'] = $request->file('surat_tugas')->store('surat_tugas');
            } else {
                $validatedData['surat_tugas'] = $penetapanTimPenyusun->surat_tugas;
            }

            $updated = $penetapanTimPenyusun->update($validatedData);
            
            if ($updated) {
                return redirect()->route('penetapan_tim_penyusun.index')->with('success', 'Data berhasil diperbarui.');
            }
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

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $timPenyusuns = PenetapanTimPenyusun::where('periode_id', $this->periodeId)
                    ->with(['kriteria', 'createdBy', 'updatedBy'])
                    ->select(['id', 'nama_PIC', 'kriteria_id', 'created_by', 'updated_by', 'surat_tugas']);

                return DataTables::of($timPenyusuns)
                    ->addIndexColumn()
                    ->addColumn('kriteria', function ($row) {
                        return 'C.' . $row->kriteria->id . ' ' . $row->kriteria->nama_kriteria;
                    })
                    ->addColumn('action', function ($row) {
                        return '
                        <a href="' . route('penetapan_tim_penyusun.edit', $row->id) . '" class="btn btn-warning btn-sm">Edit</a>
                        <form action="' . route('penetapan_tim_penyusun.destroy', $row->id) . '" method="POST" class="d-inline">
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
}
