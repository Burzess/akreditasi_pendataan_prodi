<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdentitasPengusulRequest;
use App\Models\IdentitasPengusul;
use Illuminate\Http\Request;

class IdentitasPengusulController extends Controller
{
    /**
     * Tampilkan daftar Identitas Pengusul berdasarkan `periode_id`.
     */
    public function index()
    {
        $periodeId = session()->get('periode_id');
        $identitasPengusul = IdentitasPengusul::where('periode_id', $periodeId)->first();

        return view('identitas_pengusul.index', compact('identitasPengusul'));
    }

    /**
     * Tampilkan form untuk membuat Identitas Pengusul baru.
     */
    public function create()
    {
        return view('identitas_pengusul.create');
    }

    /**
     * Simpan data Identitas Pengusul baru.
     */
    public function store(IdentitasPengusulRequest $request)
    {
        IdentitasPengusul::create(array_merge($request->validated(), [
            'periode_id' => session()->get('periode_id')
        ]));

        return redirect()->route('identitas_pengusul.index')
            ->with('success', 'Identitas Pengusul berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail Identitas Pengusul.
     */
    public function show(IdentitasPengusul $identitasPengusul)
    {
        return view('identitas_pengusul.show', compact('identitasPengusul'));
    }

    /**
     * Tampilkan form edit Identitas Pengusul.
     */
    public function edit(IdentitasPengusul $identitasPengusul)
    {
        return view('identitas_pengusul.edit', compact('identitasPengusul'));
    }

    /**
     * Update data Identitas Pengusul.
     */
    public function update(IdentitasPengusulRequest $request, IdentitasPengusul $identitasPengusul)
    {
        $identitasPengusul->update($request->validated());

        return redirect()->route('identitas_pengusul.index')
            ->with('success', 'Identitas Pengusul berhasil diperbarui.');
    }

    /**
     * Hapus Identitas Pengusul.
     */
    public function destroy(IdentitasPengusul $identitasPengusul)
    {
        $identitasPengusul->delete();

        return redirect()->route('identitas_pengusul.index')
            ->with('success', 'Identitas Pengusul berhasil dihapus.');
    }
}
