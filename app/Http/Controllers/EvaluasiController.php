<?php

namespace App\Http\Controllers;

use App\Models\Evaluasi;
use App\Models\Kriteria;
use App\Models\Penetapan;
use App\Traits\FileStorageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class EvaluasiController extends Controller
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
        $evaluasi = Evaluasi::where('kriteria_id', $kriteria_id)
            ->whereHas('penetapan', function ($query) {
                $query->where('periode_id', $this->periodeId);
            })
            ->with(['iku', 'ikt'])
            ->first();
        ;
        $iku = $evaluasi->iku->iku ?? null;
        $ikt = $evaluasi->ikt->ikt ?? null;
        return view('pages.kriteria.evaluasi.index', compact('evaluasi', 'kriteria_id', 'allKriterias', 'iku', 'ikt'));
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

        return view('pages.kriteria.evaluasi.create', compact('iku', 'ikt', 'kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dokumen_AMI' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'dokumen_survey' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'dokumen_AMI.required' => 'Dokumen AMI harus diisi.',
            'dokumen_AMI.file' => 'Dokumen AMI harus berupa file.',
            'dokumen_AMI.mimes' => 'Dokumen AMI harus berupa PDF, DOC, atau DOCX.',
            'dokumen_AMI.max' => 'Dokumen AMI tidak boleh lebih dari 5MB.',
            'dokumen_survey.required' => 'Dokumen Survey harus diisi.',
            'dokumen_survey.file' => 'Dokumen Survey harus berupa file.',
            'dokumen_survey.mimes' => 'Dokumen Survey harus berupa PDF, DOC, atau DOCX.',
            'dokumen_survey.max' => 'Dokumen Survey tidak boleh lebih dari 5MB.',
        ]);

        $kriteria_id = $request->kriteria_id;
        $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)
            ->where('periode_id', $this->periodeId)
            ->select('id')
            ->first();

        if (!$penetapan) {
            return redirect()->route('evaluasi.create', ['kriteria_id' => $kriteria_id])->with('error', 'Silahkan isi data Iku dan Ikt di penetapan terlebih dahulu.');
        }

        Evaluasi::create([
            'dokumen_AMI' => $this->simpanFile($request->file('dokumen_AMI'), 'dokumen_ami', 'AMI'),
            'dokumen_survey' => $this->simpanFile($request->file('dokumen_survey'), 'dokumen_survey', 'SURVEY'),
            'kriteria_id' => $request->kriteria_id,
            'penetapan_id' => $penetapan->id,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('evaluasi.index', ['kriteria_id' => $request->kriteria_id])->with('success', 'Dokumen evaluasi berhasil disimpan.');
    }

    public function edit($kriteria_id, Evaluasi $evaluasi)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        return view('pages.kriteria.evaluasi.edit', compact('evaluasi', 'kriteria_id', 'allKriterias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dokumen_AMI' => 'nullable|file|mimes:pdf,doc,docx',
            'dokumen_survey' => 'nullable|file|mimes:pdf,doc,docx',
        ]);

        $evaluasi = Evaluasi::findOrFail($id);

        if ($request->hasFile('dokumen_AMI')) {
            if ($evaluasi->dokumen_AMI && Storage::disk('public')->exists($evaluasi->dokumen_AMI)) {
                Storage::disk('public')->delete($evaluasi->dokumen_AMI);
            }

            $evaluasi->dokumen_AMI = $this->simpanFile($request->file('dokumen_AMI'), 'dokumen_ami', 'AMI');
        }

        if ($request->hasFile('dokumen_survey')) {
            if ($evaluasi->dokumen_survey && Storage::disk('public')->exists($evaluasi->dokumen_survey)) {
                Storage::disk('public')->delete($evaluasi->dokumen_survey);
            }

            $evaluasi->dokumen_survey = $this->simpanFile($request->file('dokumen_survey'), 'dokumen_survey', 'SURVEY');
        }

        $evaluasi->updated_by = auth()->id();
        $evaluasi->save();

        return redirect()->route('evaluasi.index', ['kriteria_id' => $evaluasi->kriteria_id])->with('success', 'Dokumen evaluasi berhasil diperbarui.');
    }

}