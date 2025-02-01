<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Pelaksanaan;
use App\Models\Penetapan;
use App\Traits\FileStorageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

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
        $kriteriaId = $request->kriteria_id;

        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });

        $pelaksanaan = Pelaksanaan::where('kriteria_id', $kriteriaId)
            ->whereHas('penetapan', function ($query) {
                $query->where('periode_id', $this->periodeId);
            })
            ->with(['iku', 'ikt'])
            ->first();

        return view('pages.kriteria.pelaksanaan', compact('pelaksanaan', 'kriteriaId', 'allKriterias'));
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


        return view('pages.kriteria.form_pelaksanaan', compact('penetapan', 'kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        try {
            $kriteriaId = $request->kriteria_id;
            $request->validate([
                'dokumen_SOP' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'laporan_pelaksanaan' => 'required|file|mimes:pdf,doc,docx|max:2048',
            ]);

            $periodeId = session()->get('periode_id');
            $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)
                ->where('periode_id', $periodeId)
                ->select('id')
                ->first();
            if (!$penetapan) {
                return redirect()->route('pelaksanaan.create', ['kriteria_id' => $kriteriaId])->with('error', 'Silahkan isi data Iku dan Ikt di penetapan terlebih dahulu.');
            }
            
            $pelaksanaan = new Pelaksanaan();
            $pelaksanaan->dokumen_SOP = $this->simpanFile($request->file('dokumen_SOP'), 'dokumen_sop', 'sop');
            $pelaksanaan->laporan_pelaksanaan = $this->simpanFile($request->file('laporan_pelaksanaan'), 'laporan_pelaksanaan', 'laporan');
            $pelaksanaan->kriteria_id = $request->kriteria_id;
            $pelaksanaan->penetapan_id = $penetapan->id;
            $pelaksanaan->created_by = auth()->id();
            $pelaksanaan->save();
            
            return redirect()->route('pelaksanaan.index', ['kriteria_id' => $kriteriaId])->with('success', 'Pelaksanaan berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->route('pelaksanaan.create', ['kriteria_id' => $kriteriaId])->with('error', 'Gagal menyimpan pelaksanaan.');
        }
    }

    public function show($id)
    {
        $pelaksanaan = Pelaksanaan::findOrFail($id);
        return view('pelaksanaan.show', compact('pelaksanaan'));
    }

    public function edit($kriteria_id, Pelaksanaan $pelaksanaan)
        {
            $allKriterias = Cache::remember('all_kriterias', 3600, function () {
                return Kriteria::all();
            });
            return view('pages.kriteria.edit_pelaksanaan', compact('pelaksanaan','kriteria_id', 'allKriterias'));
        }

        public function update(Request $request, $kriteria_id, $id)
    {
        $pelaksanaan = Pelaksanaan::findOrFail($id);
        $section = $request->input('section');

        if ($section == 'sop') {
            if ($request->hasFile('dokumen_sop')) {

                if ($pelaksanaan->dokumen_sop && Storage::exists($pelaksanaan->dokumen_sop)) {
                    Storage::delete($pelaksanaan->dokumen_sop);
                }
            
                $file = $request->file('dokumen_sop');
                $filePath = $file->store('dokumen_sop', 'public');
                $pelaksanaan->dokumen_sop = $filePath;
            }
        }

        if ($section == 'laporan') {
            if ($request->hasFile('laporan')) {
                
                if ($pelaksanaan->laporan && Storage::exists($pelaksanaan->laporan)) {
                    Storage::delete($pelaksanaan->laporan);
                }
                
                $file = $request->file('laporan');
                $filePath = $file->store('laporan_pelaksanaan', 'public');
                $pelaksanaan->laporan = $filePath;
            }
        }

        $pelaksanaan->save();

        return redirect()->route('pelaksanaan.index', $kriteria_id)->with('success', 'Data berhasil diperbarui!');
    }

}