<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penetapan;
use App\Models\Peningkatan;
use App\Traits\FileStorageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PeningkatanController extends Controller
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
        $peningkatan = Peningkatan::where('kriteria_id', $kriteria_id)
            ->whereHas('penetapan', function ($query) {
                $query->where('periode_id', $this->periodeId);
            })
            ->with(['iku', 'ikt'])
            ->first();

        $iku = $peningkatan->iku->iku ?? null;
        $ikt = $peningkatan->ikt->ikt ?? null;
        return view('pages.kriteria.peningkatan.index', compact('peningkatan', 'kriteria_id', 'allKriterias', 'iku', 'ikt'));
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

        $iku = $penetapan->iku->iku ?? null;
        $ikt = $penetapan->ikt->ikt ?? null;

        return view('pages.kriteria.peningkatan.create', compact('iku', 'ikt', 'kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'laporan_rapat_tindak_lanjut' => 'required|file|mimes:pdf,doc,docx',
            'RENOP' => 'required|file|mimes:pdf,doc,docx',
        ]);

        $kriteria_id = $request->kriteria_id;
        $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)
            ->where('periode_id', $this->periodeId)
            ->select('id')
            ->first();

        if (!$penetapan) {
            return redirect()->route('peningkatan.create', ['kriteria_id' => $kriteria_id])->with('error', 'Silahkan lengkapi data IKU dan IKT di Penetapan terlebih dahulu.');
        }

        Peningkatan::create([
            'laporan_rapat_tindak_lanjut' => $this->simpanFile($request->file('laporan_rapat_tindak_lanjut'), 'laporan_rapat_tindak_lanjut', 'laporan_rapat_tindak_lanjut'),
            'RENOP' => $this->simpanFile($request->file('RENOP'), 'RENOP', 'RENOP'),
            'kriteria_id' => $request->kriteria_id,
            'penetapan_id' => $penetapan->id,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('peningkatan.index', ['kriteria_id' => $request->kriteria_id])->with('success', 'Dokumen peningkatan berhasil disimpan.');
    }

    public function edit($kriteria_id, Peningkatan $peningkatan)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        return view('pages.kriteria.peningkatan.edit', compact('peningkatan', 'kriteria_id', 'allKriterias'));
    }

    public function update(Request $request, $kriteria_id, $peningkatan_id)
    {
        try {
            $request->validate([
                'laporan_rapat_tindak_lanjut' => 'nullable|file|mimes:pdf,doc,docx',
                'RENOP' => 'nullable|file|mimes:pdf,doc,docx',
            ]);

            $peningkatan = Peningkatan::findOrFail($peningkatan_id);

            if ($request->hasFile('laporan_rapat_tindak_lanjut')) {
                if ($peningkatan->laporan_rapat_tindak_lanjut && \Storage::disk('public')->exists($peningkatan->laporan_rapat_tindak_lanjut)) {
                    \Storage::disk('public')->delete($peningkatan->laporan_rapat_tindak_lanjut);
                }

                $peningkatan->laporan_rapat_tindak_lanjut = $this->simpanFile($request->file('laporan_rapat_tindak_lanjut'), 'laporan_rapat_tindak_lanjut', 'laporan_rapat_tindak_lanjut');
            }

            if ($request->hasFile('RENOP')) {
                if ($peningkatan->RENOP && \Storage::disk('public')->exists($peningkatan->RENOP)) {
                    \Storage::disk('public')->delete($peningkatan->RENOP);
                }

                $peningkatan->RENOP = $this->simpanFile($request->file('RENOP'), 'RENOP', 'RENOP');
            }

            $peningkatan->updated_by = auth()->id();
            $peningkatan->save();

            return redirect()->route('peningkatan.index', ['kriteria_id' => $kriteria_id])
                ->with('success', 'Dokumen peningkatan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('peningkatan.edit', ['kriteria_id' => $kriteria_id, 'peningkatan' => $peningkatan_id])
                ->with('error', 'Gagal memperbarui peningkatan.');
        }
    }

}