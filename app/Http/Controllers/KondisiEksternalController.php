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
        $kondisiEksternal = KondisiEksternal::where('periode_id', session()->get('periode_id'))->first();
        return view('pages.kondisi_eksternal.index', compact('kondisiEksternal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $content = $request->input('content');
        $newKondisiEksternal = new KondisiEksternal();
        $newKondisiEksternal->periode_id = session()->get('periode_id');
        $newKondisiEksternal->content = $content;
        $newKondisiEksternal->save();

        return redirect()->route('kondisiEksternal.index');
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
    
}
