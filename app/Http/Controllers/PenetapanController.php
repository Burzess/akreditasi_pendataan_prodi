<?php

namespace App\Http\Controllers;

use App\Models\Penetapan;
use App\Models\IKU;
use App\Models\IKT;
use Illuminate\Http\Request;

class PenetapanController extends Controller
{
    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;
        $penetapan = Penetapan::where('kriteria_id', $kriteriaId)->get();
        return view('pages.kriteria.penetapan', compact('penetapan', 'kriteriaId'));
    }

    public function create()
    {
        return view('penetapan.create');
    }

    public function store(Request $request)
    {
        try {
            $request['kriteria_id'] = $request->kriteria_id;
            $request->validate([
                'kriteria_id' => 'required|exists:kriterias,id',
                'RENTRA' => 'required|file',
                'RENOP' => 'required|file',
                'SK' => 'required|file',
                'standar_mutu' => 'required|file',
            ], [
                'RENTRA.required' => 'RENTRA harus diisi.',
                'RENOP.required' => 'RENOP harus diisi.',
                'SK.required' => 'SK harus diisi.',
                'standar_mutu.required' => 'Standar Mutu harus diisi.',
                'kriteria_id.required' => 'Kriteria ID harus diisi.',
                'kriteria_id.exists' => 'Kriteria ID tidak valid.'
            ]);

            $iku = IKU::create([
                'keterangan' => $request->keterangan_iku,
                'target' => $request->target_iku,
                'capaian' => $request->capaian_iku,
            ]);

            $ikt = IKT::create([
                'keterangan' => $request->keterangan_ikt,
                'target' => $request->target_ikt,
                'capaian' => $request->capaian_ikt,
            ]);

            $penetapan = Penetapan::create(array_merge($request->all(), [
                'IKU_id' => $iku->id, 
                'IKT_id' => $ikt->id, 
            ]));

            return redirect()->route('penetapan.index', $request->kriteria_id)->with('success', 'Penetapan berhasil ditambahkan.');
        } catch (\Exception $e) {
            \Log::info($e);
            return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi. ' . $e->getMessage());
        }
    }

    public function edit(Penetapan $penetapan)
    {
        return view('penetapan.edit', compact('penetapan'));
    }

    public function update(Request $request, Penetapan $penetapan)
    {
        $request->validate([
            'RENTRA' => 'required',
            'RENOP' => 'required',
            'SK' => 'required',
            'standar_mutu' => 'required',
            'kriteria_id' => 'required|exists:kriterias,id'
        ]);

        $penetapan->update($request->all());
        return redirect()->route('penetapan.index')->with('success', 'Penetapan berhasil diperbarui.');
    }

    public function destroy(Penetapan $penetapan)
    {
        $penetapan->delete();
        return redirect()->route('penetapan.index')->with('success', 'Penetapan berhasil dihapus.');
    }
} 