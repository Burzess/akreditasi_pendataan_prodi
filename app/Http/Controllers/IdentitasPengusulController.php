<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdentitasPengusulRequest;
use Illuminate\Http\Request;
use App\Models\IdentitasPengusul;

class IdentitasPengusulController extends Controller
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
        $identitasPengusul = IdentitasPengusul::where('periode_id', $this->periodeId)->first();
        return view('pages.identitas_pengusul.index', compact('identitasPengusul'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('identitas_pengusul.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IdentitasPengusulRequest $request)
    {
        $request['periode_id'] = $this->periodeId;

        IdentitasPengusul::create($request->all());

        return redirect()->route('identitas_pengusul.index')->with('success', 'Identitas Pengusul berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $identitasPengusul = IdentitasPengusul::findOrFail($id);
        return view('identitas_pengusul.show', compact('identitasPengusul'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $identitasPengusul = IdentitasPengusul::findOrFail($id);
        return view('identitas_pengusul.edit', compact('identitasPengusul'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IdentitasPengusulRequest $request, $id)
    {
        $request['periode_id'] = $this->periodeId;

        $identitasPengusul = IdentitasPengusul::findOrFail($id);
        $identitasPengusul->update($request->all());

        return redirect()->route('identitas_pengusul.index')->with('success', 'Identitas Pengusul berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $identitasPengusul = IdentitasPengusul::findOrFail($id);
        $identitasPengusul->delete();

        return redirect()->route('identitas_pengusul.index')->with('success', 'Identitas Pengusul berhasil dihapus.');
    }
}
