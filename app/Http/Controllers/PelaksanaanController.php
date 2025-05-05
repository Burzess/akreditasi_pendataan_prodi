<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Pelaksanaan;
use App\Models\Penetapan;
use App\Traits\FileStorageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Storage;

class PelaksanaanController extends Controller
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

        $pelaksanaan = Pelaksanaan::where('kriteria_id', $kriteria_id)
            ->whereHas('penetapan', function ($query) {
                $query->where('periode_id', $this->periodeId);
            })
            ->with(['iku', 'ikt'])
            ->first();

        return view('pages.kriteria.pelaksanaan.index', compact('pelaksanaan', 'kriteria_id', 'allKriterias'));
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

        return view('pages.kriteria.pelaksanaan.create', compact('penetapan', 'kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        try {
            $kriteria_id = $request->kriteria_id;
            $request->validate([
                'SOP' => 'required|file|mimes:pdf,doc,docx|max:5120',
                'laporan_pelaksanaan' => 'required|file|mimes:pdf,doc,docx|max:5120',
            ]);

            $periodeId = session()->get('periode_id');
            $penetapan = Penetapan::where('kriteria_id', $kriteria_id)
                ->where('periode_id', $this->periodeId)
                ->with(['iku', 'ikt'])
                ->first();

            if (!$penetapan) {
                return redirect()->route('pelaksanaan.create', ['kriteria_id' => $kriteria_id])->with('error', 'Silahkan isi data Iku dan Ikt di penetapan terlebih dahulu.');
            }

            Pelaksanaan::create([
                'dokumen_SOP' => $this->simpanFile($request->file('SOP'), 'dokumen_sop', 'SOP'),
                'laporan_pelaksanaan' => $this->simpanFile($request->file('laporan_pelaksanaan'), 'laporan_pelaksanaan', 'laporan'),
                'kriteria_id' => $request->kriteria_id,
                'penetapan_id' => $penetapan->id,
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('pelaksanaan.index', ['kriteria_id' => $kriteria_id])->with('success', 'Dokumen pelaksanaan berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->route('pelaksanaan.create', ['kriteria_id' => $kriteria_id])->with('error', 'Gagal mengupload dokumen.');
        }
    }

    public function edit($kriteria_id, Pelaksanaan $pelaksanaan)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        return view('pages.kriteria.pelaksanaan.edit', compact('pelaksanaan', 'kriteria_id', 'allKriterias'));
    }

    public function update(Request $request, $kriteria_id, $id)
    {
        $pelaksanaan = Pelaksanaan::findOrFail($id);
        $section = $request->input('section');

        if ($section == 'SOP' && $request->hasFile('SOP')) {
            if ($pelaksanaan->dokumen_sop && Storage::disk('public')->exists($pelaksanaan->dokumen_sop)) {
                Storage::disk('public')->delete($pelaksanaan->dokumen_sop);
            }

            $pelaksanaan->dokumen_sop = $this->simpanFile($request->file('SOP'), 'dokumen_sop', 'SOP');
        }

        if ($section == 'laporan_pelaksanaan' && $request->hasFile('laporan_pelaksanaan')) {
            if ($pelaksanaan->laporan_pelaksanaan && Storage::disk('public')->exists($pelaksanaan->laporan_pelaksanaan)) {
                Storage::disk('public')->delete($pelaksanaan->laporan_pelaksanaan);
            }

            $pelaksanaan->laporan_pelaksanaan = $this->simpanFile($request->file('laporan_pelaksanaan'), 'laporan_pelaksanaan', 'LAPORAN');
        }

        $pelaksanaan->save();

        return redirect()->route('pelaksanaan.index', $kriteria_id)->with('success', 'Dokumen pelaksanaan berhasil diperbarui!');
    }


}