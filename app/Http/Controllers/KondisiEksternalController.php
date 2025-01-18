<?php

namespace App\Http\Controllers;

use App\Models\KondisiEksternal;
use Illuminate\Http\Request;

class KondisiEksternalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kondisiEksternal = KondisiEksternal::first();
        return view('pages.kondisi_eksternal.index', compact('kondisiEksternal'));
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
        $newKondisiEksternal = new KondisiEksternal();
        $newKondisiEksternal->content = $content;
        $newKondisiEksternal->save();

        return redirect()->route('kondisiEksternal.index');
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
        $kondisiEksternal = KondisiEksternal::findOrFail($id);
        $kondisiEksternal->content = $content;
        $kondisiEksternal->save();

        return redirect()->route('kondisiEksternal.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
