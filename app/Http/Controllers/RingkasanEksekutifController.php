<?php

namespace App\Http\Controllers;

use App\Models\RingkasanEksekutif;
use Illuminate\Http\Request;

class RingkasanEksekutifController extends Controller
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
        $ringkasanEksekutif = RingkasanEksekutif::where('periode_id', $this->periodeId)->first();
        return view('pages.ringkasan_eksekutif.index', compact('ringkasanEksekutif'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $ringkasanEksekutif = RingkasanEksekutif::create([
            'periode_id' => $this->periodeId,
            'content' => $request->input('content'),
        ]);

        return redirect()->route('ringkasanEksekutif.index')
            ->with('success', 'Ringkasan Eksekutif berhasil disimpan.');
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ringkasanEksekutif = RingkasanEksekutif::findOrFail($id);
        $ringkasanEksekutif->update(['content' => $request->input('content')]);

        return redirect()->route('ringkasanEksekutif.index')
            ->with('success', 'Ringkasan Eksekutif berhasil diperbarui.');
    }

}
