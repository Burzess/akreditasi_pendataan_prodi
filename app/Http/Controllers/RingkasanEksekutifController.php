<?php

namespace App\Http\Controllers;

use App\Models\RingkasanEksekutif;
use Illuminate\Http\Request;

class RingkasanEksekutifController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ringkasanEksekutif = RingkasanEksekutif::first();
        return view('pages.ringkasan_eksekutif', compact('ringkasanEksekutif'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $content = $request->input('content');
        $ringkasanEksekutif = new RingkasanEksekutif();
        $ringkasanEksekutif->content = $content;
        $ringkasanEksekutif->save();

        return redirect()->route('ringkasanEksekutif.index');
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
        $content = $request->input('content');
        $ringkasanEksekutif = RingkasanEksekutif::findOrFail($id);
        $ringkasanEksekutif->content = $content;
        $ringkasanEksekutif->save();

        return redirect()->route('ringkasanEksekutif.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
