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
        $kriteriaId = $request->kriteria_id;
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        $pengendalian = Pengendalian::where('kriteria_id', $kriteriaId)

            ->whereHas('penetapan', function ($query) {
                $query->where('periode_id', $this->periodeId);
            })

            ->with(['iku', 'ikt'])
            ->first();
        $iku = $pengendalian->iku ?? null;
        $ikt = $pengendalian->IKT ?? null;
        return view('pages.kriteria.pengendalian', compact('pengendalian', 'kriteriaId', 'allKriterias', 'iku', 'ikt'));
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

        return view('pages.kriteria.form_pengendalian', compact('penetapan', 'kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'rapat_tinjauan' => 'required|file|mimes:pdf,doc,docx',
            ]);

            $kriteriaId = $request->kriteria_id;
            $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)
                ->where('periode_id', $this->periodeId)
                ->select('id')
                ->first();
            if (!$penetapan) {
                return redirect()->route('pengendalian.create', ['kriteria_id' => $kriteriaId])->with('error', 'Silahkan lengkapi data IKU dan IKT di penetapan terlebih dahulu.');
            }

            $pengendalian = new Pengendalian();
            $pengendalian->laporan_rapat_tinjau_manajemen = $this->simpanFile($request->file('rapat_tinjauan'), 'rapat_tinjauan', 'laporan_tinjauan');
            $pengendalian->kriteria_id = $request->kriteria_id;
            $pengendalian->penetapan_id = $penetapan->id;
            $pengendalian->created_by = auth()->id();
            $pengendalian->save();

            return redirect()->route('pengendalian.index', ['kriteria_id' => $request->kriteria_id])->with('success', 'Data pengendalian berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->route('pengendalian.create', ['kriteria_id' => $request->kriteria_id])->with('error', 'Gagal menyimpan pengendalian.');
        }
    }

    public function edit($kriteria_id, Pengendalian $pengendalian)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        return view('pages.kriteria.edit_pengendalian', compact('pengendalian', 'kriteria_id', 'allKriterias'));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'rapat_tinjauan' => 'nullable|file|mimes:pdf,doc,docx',
            ]);

            $pengendalian = Pengendalian::findOrFail($id);
            if ($request->hasFile('rapat_tinjauan')) {
                if ($pengendalian->laporan_rapat_tinjau_manajemen && \Storage::disk('public')->exists($pengendalian->laporan_rapat_tinjau_manajemen)) {
                    \Storage::disk('public')->delete($pengendalian->laporan_rapat_tinjau_manajemen);
                }
                \Log::info($request);
                $pengendalian->laporan_rapat_tinjau_manajemen = $this->simpanFile($request->file('rapat_tinjauan'), 'rapat_tinjauan', 'laporan_tinjauan');
            }

            $pengendalian->updated_by = auth()->id();
            $pengendalian->save();

            return redirect()->route('pengendalian.index', ['kriteria_id' => $pengendalian->kriteria_id])->with('success', 'Data pengendalian berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('pengendalian.index', ['kriteria_id' => $pengendalian->kriteria_id])->with('error', 'Gagal memperbarui pengendalian.');
        }
    }

}