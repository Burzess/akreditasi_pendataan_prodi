<?php

namespace App\Http\Controllers;

use App\Models\Evaluasi;
use App\Models\Kriteria;
use App\Models\Penetapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EvaluasiController extends Controller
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
        $evaluasi = Evaluasi::where('kriteria_id', $kriteriaId)
            ->whereHas('penetapan', function ($query) {
                $query->where('periode_id', $this->periodeId);
            })

            ->with(['iku', 'ikt'])
            ->first();;
        $iku = $evaluasi->iku ?? null;
        $ikt = $evaluasi->IKT ?? null;
        return view('pages.kriteria.evaluasi', compact('evaluasi', 'kriteriaId', 'allKriterias', 'iku', 'ikt'));
    }

    public function create($kriteria_id)
    {
        $allKriterias = Kriteria::all();
        $penetapan = Penetapan::where('kriteria_id', $kriteria_id)
            ->where('periode_id', $this->periodeId)
            ->with(['iku', 'ikt'])

            ->first();

        return view('pages.kriteria.form_evaluasi', compact('penetapan', 'kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'dokumen_AMI' => 'required|file|mimes:pdf,doc,docx',
                'dokumen_survey' => 'required|file|mimes:pdf,doc,docx',
            ]);
            
            $kriteriaId = $request->kriteria_id;
            $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)
                ->where('periode_id', $this->periodeId)
                ->select('id')

                ->first();
            if (!$penetapan) {
                return redirect()->route('evaluasi.create', ['kriteria_id' => $kriteriaId])->with('error', 'Silahkan isi data Iku dan Ikt di penetapan terlebih dahulu.');
            }

            $evaluasi = new Evaluasi();
            $evaluasi->dokumen_AMI = $this->simpanFile($request->file('dokumen_AMI'), 'dokumen_ami', 'ami');
            $evaluasi->dokumen_survey = $this->simpanFile($request->file('dokumen_survey'), 'dokumen_survey', 'survey');
            $evaluasi->kriteria_id = $request->kriteria_id;
            $evaluasi->penetapan_id = $penetapan->id;
            $evaluasi->created_by = auth()->id();
            $evaluasi->save();

            return redirect()->route('evaluasi.index', ['kriteria_id' => $request->kriteria_id])->with('success', 'Evaluasi berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->route('evaluasi.create', ['kriteria_id' => $request->kriteria_id])->with('error', 'Gagal menyimpan evaluasi.');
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