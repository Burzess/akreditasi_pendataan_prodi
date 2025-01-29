<?php

namespace App\Http\Controllers;

use App\Models\IdentitasTimPenyusun;
use Illuminate\Http\Request;

class IdentitasTimPenyusunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $identitasTimPenyusuns = IdentitasTimPenyusun::where('periode_id', session()->get('periode_id'))->paginate(10);
        // \Log::info($identitasTimPenyusuns);
        return view('identitas_tim_penyusun.index', compact('identitasTimPenyusuns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('identitas_tim_penyusun.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $request->merge(['periode_id' => session()->get('periode_id')]);
        \Log::info($request);

        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'NIP' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
        ], [
            'nama.required' => 'Nama harus diisi.',
            'nama.string' => 'Nama harus berupa string.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'NIP.required' => 'NIP harus diisi.',
            'NIP.string' => 'NIP harus berupa string.',
            'NIP.max' => 'NIP tidak boleh lebih dari 255 karakter.',
            'jabatan.required' => 'Jabatan harus diisi.',
            'jabatan.string' => 'Jabatan harus berupa string.',
            'jabatan.max' => 'Jabatan tidak boleh lebih dari 255 karakter.',
        ]);
        $validatedData['periode_id'] = $request->session()->get('periode_id');

        IdentitasTimPenyusun::create($validatedData);

        return redirect()->route('identitas_tim_penyusun.index')->with('success', 'Identitas Tim Penyusun berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
