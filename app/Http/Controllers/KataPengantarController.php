<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KataPengantar;

class KataPengantarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kataPengantar = KataPengantar::first();
        return view('pages.kata_pengantar', compact('kataPengantar'));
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
        $newKataPengantar = new KataPengantar();
        $newKataPengantar->content = $content;
        $newKataPengantar->save();

        return redirect()->route('kataPengantar.index');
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
    public function update(Request $request, $id)
    {
        $content = $request->input('content');
        $kataPengantar = KataPengantar::findOrFail($id);
        $kataPengantar->content = $content;
        $kataPengantar->save();

        return redirect()->route('kataPengantar.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
