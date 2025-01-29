<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penetapan;
use App\Models\Pengendalian;
use Illuminate\Http\Request;
use Storage;

class PengendalianController extends Controller
{
    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;
        $allKriterias = Kriteria::all();
        $periodeId = session()->get('periode_id');
        $pengendalian = Pengendalian::where('kriteria_id', $kriteriaId)
            ->whereHas('penetapan', function ($query) use ($periodeId) {
                $query->where('periode_id', $periodeId);
            })
            ->with(['iku', 'ikt'])
            ->first();
        $iku = $pengendalian->iku ?? null;
        $ikt = $pengendalian->IKT ?? null;
        return view('pages.kriteria.pengendalian', compact('pengendalian', 'kriteriaId', 'allKriterias', 'iku', 'ikt'));
    }

    public function create($kriteria_id)
    {
        $allKriterias = Kriteria::all();
        $periodeId = session()->get('periode_id');
        $penetapan = Penetapan::where('kriteria_id', $kriteria_id)
            ->where('periode_id', $periodeId)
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
            $periodeId = session()->get('periode_id');
            $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)
                ->where('periode_id', $periodeId)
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

    private function simpanFile($file, $folder, $prefix)
    {
        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        $filename = $prefix . '_' . time() . '.' . $file->extension();

        return $file->storeAs($folder, $filename, 'public');
    }
}