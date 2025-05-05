<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penetapan;
use App\Models\Pengendalian;
use App\Traits\FileStorageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PengendalianController extends Controller
{
    use FileStorageTrait;

    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }
    public function index(Request $request)
    {
        $kriteria_id = $request->kriteria_id;
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        $pengendalian = Pengendalian::where('kriteria_id', $kriteria_id)

            ->whereHas('penetapan', function ($query) {
                $query->where('periode_id', $this->periodeId);
            })
            ->with(['iku', 'ikt'])
            ->first();
        $iku = $pengendalian->iku->iku ?? null;
        $ikt = $pengendalian->ikt->ikt ?? null;
        return view('pages.kriteria.pengendalian.index', compact('pengendalian', 'kriteria_id', 'allKriterias', 'iku', 'ikt'));
    }

    public function create($kriteria_id)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        $penetapan = Penetapan::where('kriteria_id', $kriteria_id)
            ->where('periode_id', $this->periodeId)
            ->with(['iku', 'ikt'])
            ->first();
        $iku = $penetapan->iku ?? null;
        $ikt = $penetapan->ikt ?? null;
        return view('pages.kriteria.pengendalian.create', compact('iku', 'ikt', 'kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rapat_tinjauan' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'rapat_tinjauan.required' => 'Laporan rapat tinjauan harus diisi.',
            'rapat_tinjauan.file' => 'Laporan rapat tinjauan harus berupa file.',
            'rapat_tinjauan.mimes' => 'Laporan rapat tinjauan harus berupa PDF, DOC, atau DOCX.',
            'rapat_tinjauan.max' => 'Laporan rapat tinjauan tidak boleh lebih dari 5MB.',
        ]);

        $kriteria_id = $request->kriteria_id;
        $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)
            ->where('periode_id', $this->periodeId)
            ->select('id')
            ->first();

        if (!$penetapan) {
            return redirect()->route('pengendalian.create', ['kriteria_id' => $kriteria_id])->with('error', 'Silahkan lengkapi data IKU dan IKT di penetapan terlebih dahulu.');
        }

        Pengendalian::create([
            'laporan_rapat_tinjau_manajemen' => $this->simpanFile($request->file('rapat_tinjauan'), 'rapat_tinjauan', 'laporan_tinjauan'),
            'kriteria_id' => $request->kriteria_id,
            'penetapan_id' => $penetapan->id,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('pengendalian.index', ['kriteria_id' => $request->kriteria_id])->with('success', 'Dokumen pengendalian berhasil disimpan.');
    }

    public function edit($kriteria_id, Pengendalian $pengendalian)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        return view('pages.kriteria.pengendalian.edit', compact('pengendalian', 'kriteria_id', 'allKriterias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'rapat_tinjauan' => 'nullable|file|mimes:pdf,doc,docx',
        ]);

        $pengendalian = Pengendalian::findOrFail($id);
        if ($request->hasFile('rapat_tinjauan')) {
            if ($pengendalian->laporan_rapat_tinjau_manajemen && \Storage::disk('public')->exists($pengendalian->laporan_rapat_tinjau_manajemen)) {
                \Storage::disk('public')->delete($pengendalian->laporan_rapat_tinjau_manajemen);
            }

            $pengendalian->laporan_rapat_tinjau_manajemen = $this->simpanFile($request->file('rapat_tinjauan'), 'rapat_tinjauan', 'laporan_tinjauan');
        }

        $pengendalian->updated_by = auth()->id();
        $pengendalian->save();

        return redirect()->route('pengendalian.index', ['kriteria_id' => $pengendalian->kriteria_id])->with('success', 'Dokumen pengendalian berhasil diperbarui.');
    }

}