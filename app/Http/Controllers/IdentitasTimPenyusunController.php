<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdentitasTimPenyusunRequest;
use App\Models\IdentitasTimPenyusun;
use Illuminate\Http\Request;

class IdentitasTimPenyusunController extends Controller
{
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $identitasTimPenyusuns = IdentitasTimPenyusun::where('periode_id', $this->periodeId)->paginate(10);
        return view('identitas_tim_penyusun.index', compact('identitasTimPenyusuns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('identitas_tim_penyusun.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IdentitasTimPenyusunRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['periode_id'] = $this->periodeId;
    
        IdentitasTimPenyusun::create($validatedData);
    
        return redirect()->route('identitas_tim_penyusun.index')->with('success', 'Identitas Tim Penyusun berhasil ditambahkan.');
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IdentitasTimPenyusun $identitasTimPenyusun)
    {
        return view('identitas_tim_penyusun.form', compact('identitasTimPenyusun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IdentitasTimPenyusunRequest $request, IdentitasTimPenyusun $identitasTimPenyusun)
    {
        $identitasTimPenyusun->update($request->validated());
    
        return redirect()->route('identitas_tim_penyusun.index')->with('success', 'Identitas Tim Penyusun berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IdentitasTimPenyusun $identitasTimPenyusun)
    {
        $identitasTimPenyusun->delete();
    
        return redirect()->route('identitas_tim_penyusun.index')->with('success', 'Identitas Tim Penyusun berhasil dihapus.');
    }
}
