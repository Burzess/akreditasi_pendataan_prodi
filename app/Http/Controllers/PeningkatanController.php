<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penetapan;
use App\Models\Peningkatan;
use Illuminate\Http\Request;
use Storage;

class PeningkatanController extends Controller
{
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }
    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;

        $allKriterias = Kriteria::all();
        $peningkatan = Peningkatan::where('kriteria_id', $kriteriaId)
            ->whereHas('penetapan', function ($query) {
                $query->where('periode_id', $this->periodeId);
            })
            ->with(['iku', 'ikt'])
            ->first();

        $iku = $peningkatan->iku ?? null;
        $ikt = $peningkatan->IKT ?? null;
        return view('pages.kriteria.peningkatan', compact('peningkatan', 'kriteriaId', 'allKriterias', 'iku', 'ikt'));
    }


    public function create($kriteria_id)
    {
        $allKriterias = Kriteria::all();
        $penetapan = Penetapan::where('kriteria_id', $kriteria_id)
            ->where('periode_id', $this->periodeId)
            ->with(['iku', 'ikt'])

            ->first();

        return view('pages.kriteria.form_peningkatan', compact('penetapan', 'kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'laporan_rapat_tindak_lanjut' => 'required|file|mimes:pdf,doc,docx',
            ]);
            
            $kriteriaId = $request->kriteria_id;
            $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)
                ->where('periode_id', $this->periodeId)
                ->select('id')
                ->first();
            if (!$penetapan) {
                return redirect()->route('peningkatan.create', ['kriteria_id' => $kriteriaId])->with('error', 'Silahkan lengkapi data IKU dan IKT di penetapan terlebih dahulu.');
            }

            $peningkatan = new Peningkatan();
            $peningkatan->laporan_rapat_tindak_lanjut = $this->simpanFile($request->file('laporan_rapat_tindak_lanjut'), 'laporan_rapat_tindak_lanjut', 'laporan_rapat_tindak_lanjut');
            $peningkatan->RENOP = $this->simpanFile($request->file('RENOP'), 'RENOP', 'RENOP');
            $peningkatan->kriteria_id = $request->kriteria_id;
            $peningkatan->penetapan_id = $penetapan->id;
            $peningkatan->created_by = auth()->id();
            $peningkatan->save();

            return redirect()->route('peningkatan.index', ['kriteria_id' => $request->kriteria_id])->with('success', 'Data peningkatan berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->route('peningkatan.create', ['kriteria_id' => $request->kriteria_id])->with('error', 'Gagal menyimpan peningkatan.');
        }
    }

    private function simpanFile($file, $folder, $prefix)
    {
        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        $filename = $prefix . '_' . time() . '.' . $file->extension();

        return $file->storeAs($folder, $filename, 'public');
    }
}