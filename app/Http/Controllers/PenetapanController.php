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
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });

        $penetapan = Penetapan::where('kriteria_id', $kriteriaId)
            ->where('periode_id', $this->periodeId)
            ->with(['iku', 'ikt'])
            ->first();

        return view('pages.kriteria.penetapan', compact('penetapan', 'kriteriaId', 'allKriterias'));
    }

    public function create($kriteria_id)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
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
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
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

            $penetapan = Penetapan::create([
                'kriteria_id' => $request->kriteria_id,
                'periode_id' => $this->periodeId,
                'IKU_id' => $iku->id,
                'IKT_id' => $ikt->id,
                'RENTRA' => $this->simpanFile($request->file('RENTRA'), 'penetapan/RENTRA', 'RENTRA'),
                'RENOP' => $this->simpanFile($request->file('RENOP'), 'penetapan/RENOP', 'RENOP'),
                'SK' => $this->simpanFile($request->file('SK'), 'penetapan/SK', 'SK'),
                'standar_mutu' => $this->simpanFile($request->file('standar_mutu'), 'penetapan/standar_mutu', 'standar_mutu'),
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

        return redirect()->route('penetapan.index', $request->kriteria_id)->with('success', 'Penetapan berhasil ditambahkan.');
    }

    public function edit($kriteria_id, Penetapan $penetapan)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
    return view('pages.kriteria.edit_penetapan', compact('penetapan', 'kriteria_id', 'allKriterias'));
    }
    

    public function update(Request $request, $kriteria_id, $penetapan_id)
    {
        $section = $request->input('section', 'iku'); // Default ke IKU
    
        $rules = [];
    
        if ($section == 'iku') {
            $rules = [
                'keterangan_iku' => 'required|string',
                'target_iku' => 'required|string',
                'capaian_iku' => 'required|numeric|min:0|max:100',
            ];
        } elseif ($section == 'ikt') {
            $rules = [
                'keterangan_ikt' => 'required|string',
                'target_ikt' => 'required|string',
                'capaian_ikt' => 'required|numeric|min:0|max:100',
            ];
        } elseif ($section == 'dokumen') {
            $rules = [
                'RENTRA' => 'nullable|mimes:pdf,doc,docx|max:2048',
                'RENOP' => 'nullable|mimes:pdf,doc,docx|max:2048',
                'SK' => 'nullable|mimes:pdf,doc,docx|max:2048',
                'standar_mutu' => 'nullable|mimes:pdf,doc,docx|max:2048',
            ];
        }
    
        $validatedData = $request->validate($rules);
    
        $penetapan = Penetapan::where('kriteria_id', $kriteria_id)->findOrFail($penetapan_id);
    
        if ($section == 'iku' && $penetapan->iku) {
            $penetapan->iku->update([
                'keterangan' => $validatedData['keterangan_iku'],
                'target' => $validatedData['target_iku'],
                'capaian' => $validatedData['capaian_iku'],
            ]);
        } elseif ($section == 'ikt' && $penetapan->ikt) {
            $penetapan->ikt->update([
                'keterangan' => $validatedData['keterangan_ikt'],
                'target' => $validatedData['target_ikt'],
                'capaian' => $validatedData['capaian_ikt'],
            ]);
        } elseif ($section == 'dokumen') {
            if ($request->hasFile('RENTRA')) {
                $penetapan->RENTRA = $request->file('RENTRA')->store('penetapan/RENTRA', 'public');
            }
            if ($request->hasFile('RENOP')) {
                $penetapan->RENOP = $request->file('RENOP')->store('penetapan/RENOP', 'public');
            }
            if ($request->hasFile('SK')) {
                $penetapan->SK = $request->file('SK')->store('penetapan/SK', 'public');
            }
            if ($request->hasFile('standar_mutu')) {
                $penetapan->standar_mutu = $request->file('standar_mutu')->store('penetapan/standar_mutu', 'public');
            }
        }
    
        $penetapan->save();
    
        return redirect()->route('penetapan.index', $kriteria_id)->with('success', 'Penetapan berhasil diperbarui.');
    }
    

}
