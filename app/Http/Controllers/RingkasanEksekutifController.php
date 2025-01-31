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
        return view('pages.ringkasan_eksekutif', compact('ringkasanEksekutif'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $content = $request->input('content');
        $ringkasanEksekutif = new RingkasanEksekutif();
        $ringkasanEksekutif->periode_id = $this->periodeId;
        $ringkasanEksekutif->content = $content;
        $ringkasanEksekutif->save();

        return redirect()->route('ringkasanEksekutif.index');
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $content = $request->input('content');
        $ringkasanEksekutif = RingkasanEksekutif::findOrFail($id);
        $ringkasanEksekutif->content = $content;
        $ringkasanEksekutif->save();

        return redirect()->route('ringkasanEksekutif.index');
    }

}
