<?php

namespace App\Http\Controllers;

use App\Traits\FileStorageTrait;
use App\Models\Kriteria;
use App\Models\Penetapan;
use App\Models\IKU;
use App\Models\IKT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenetapanController extends Controller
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
        $allKriterias =  Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });;
        $penetapan = Penetapan::where('kriteria_id', $kriteriaId)
            ->where('periode_id', $this->periodeId)
            ->with(['iku', 'ikt'])
            ->first();

        return view('pages.kriteria.penetapan', compact('penetapan', 'kriteriaId', 'allKriterias'));
    }

    public function create($kriteria_id)
    {
        $allKriterias =  Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });;
        return view('pages.kriteria.form_penetapan', compact('kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $request['kriteria_id'] = $request->kriteria_id;
            $validator = \Validator::make($request->all(), [
                'RENTRA' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'RENOP' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'SK' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'standar_mutu' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'keterangan_iku' => 'required',
                'target_iku' => 'required',
                'capaian_iku' => 'required',
                'keterangan_ikt' => 'required',
                'target_ikt' => 'required',
                'capaian_ikt' => 'required',
            ], [
                'RENTRA.required' => 'File RENTRA harus diisi',
                'RENTRA.file' => 'File RENTRA harus berupa file',
                'RENTRA.mimes' => 'File RENTRA harus berformat pdf, doc, atau docx',
                'RENTRA.max' => 'File RENTRA tidak boleh lebih dari 2MB',
                'RENOP.required' => 'File RENOP harus diisi',
                'RENOP.file' => 'File RENOP harus berupa file',
                'RENOP.mimes' => 'File RENOP harus berformat pdf, doc, atau docx',
                'RENOP.max' => 'File RENOP tidak boleh lebih dari 2MB',
                'SK.required' => 'File SK harus diisi',
                'SK.file' => 'File SK harus berupa file',
                'SK.mimes' => 'File SK harus berformat pdf, doc, atau docx',
                'SK.max' => 'File SK tidak boleh lebih dari 2MB',
                'standar_mutu.required' => 'File standar mutu harus diisi',
                'standar_mutu.file' => 'File standar mutu harus berupa file',
                'standar_mutu.mimes' => 'File standar mutu harus berformat pdf, doc, atau docx',
                'standar_mutu.max' => 'File standar mutu tidak boleh lebih dari 2MB',
                'keterangan_iku.required' => 'Keterangan IKU harus diisi',
                'target_iku.required' => 'Target IKU harus diisi',
                'capaian_iku.required' => 'Capaian IKU harus diisi',
                'keterangan_ikt.required' => 'Keterangan IKT harus diisi',
                'target_ikt.required' => 'Target IKT harus diisi',
                'capaian_ikt.required' => 'Capaian IKT harus diisi',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->with('error', $validator->errors())->withInput();
            }

            $iku = IKU::create([
                'periode_id' => $this->periodeId,
                'keterangan' => $request->keterangan_iku,
                'target' => $request->target_iku,
                'capaian' => $request->capaian_iku,
            ]);

            $ikt = IKT::create([
                'periode_id' => $this->periodeId,
                'keterangan' => $request->keterangan_ikt,
                'target' => $request->target_ikt,
                'capaian' => $request->capaian_ikt,
            ]);

            $rentraPath = $this->simpanFile($request->file('RENTRA'), 'penetapan/RENTRA', 'RENTRA');
            $renopPath = $this->simpanFile($request->file('RENOP'), 'penetapan/RENOP', 'RENOP');
            $skPath = $this->simpanFile($request->file('SK'), 'penetapan/SK', 'SK');
            $standarMutuPath = $this->simpanFile($request->file('standar_mutu'), 'penetapan/standar_mutu', 'standar_mutu');

            $penetapan = Penetapan::create([
                'kriteria_id' => $request->kriteria_id,
                'periode_id' => $this->periodeId,
                'IKU_id' => $iku->id,
                'IKT_id' => $ikt->id,
                'RENTRA' => $rentraPath,
                'RENOP' => $renopPath,
                'SK' => $skPath,
                'standar_mutu' => $standarMutuPath,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            
            Storage::disk('public')->delete([
                $rentraPath ?? '',
                $renopPath ?? '',
                $skPath ?? '',
                $standarMutuPath ?? ''
            ]);

            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

        return redirect()->route('penetapan.index', $request->kriteria_id)->with('success', 'Penetapan berhasil ditambahkan.');
    }

    public function edit(Penetapan $penetapan)
    {
        return view('pages.kriteria.form-penetapan', compact('penetapan'));
    }

    public function update(Request $request, Penetapan $penetapan)
    {
        $request->validate([
            'RENTRA' => 'required',
            'RENOP' => 'required',
            'SK' => 'required',
            'standar_mutu' => 'required',
        ]);

        $penetapan->update($request->all());
        return redirect()->route('penetapan.index')->with('success', 'Penetapan berhasil diperbarui.');
    }
}