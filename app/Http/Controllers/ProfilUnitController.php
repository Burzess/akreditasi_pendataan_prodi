<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilUnit;

class ProfilUnitController extends Controller
{
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }

    public function index()
    {
        $profilUnit = ProfilUnit::where('periode_id', $this->periodeId)->first();
        return view('profil_unit.index', compact('profilUnit'));
    }

    public function store(Request $request)
    {
        try {
            $profilUnit = new ProfilUnit($request->all());
    
            $metadata = [];
            foreach ($request->all() as $field => $value) {
                if ($field !== '_token') {
                    $metadata[$field] = [
                        'created_by' => auth()->user()->name,
                        'created_at' => now()->toDateTimeString(),
                        'updated_by' => auth()->user()->name,
                        'updated_at' => now()->toDateTimeString()
                    ];
                }
            }
    
            $profilUnit->periode_id = $this->periodeId;
            $profilUnit->metadata = $metadata;
            $profilUnit->save();
    
            return redirect()->back()->with('success', 'Data berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    

    public function update(Request $request, ProfilUnit $profilUnit)
    {
        $fields = $request->except(['_token', '_method']);
        foreach ($fields as $field => $value) {
            $profilUnit->$field = $value;

            $metadata = $profilUnit->metadata ?? [];
            if (isset($metadata[$field])) {
                $metadata[$field]['updated_by'] = auth()->user()->name;
                $metadata[$field]['updated_at'] = now()->toDateTimeString();
            } else {
                $metadata[$field] = [
                    'created_by' => auth()->user()->name,
                    'created_at' => now()->toDateTimeString(),
                    'updated_by' => auth()->user()->name,
                    'updated_at' => now()->toDateTimeString()
                ];
            }

            $profilUnit->metadata = $metadata;
        }

        $profilUnit->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Data berhasil diperbarui']);
        }

        return redirect()->back()->with('success', 'Data berhasil diperbarui.');
    }
}
