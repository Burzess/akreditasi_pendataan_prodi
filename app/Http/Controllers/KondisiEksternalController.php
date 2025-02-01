<?php

namespace App\Http\Controllers;

use App\Models\KondisiEksternal;
use Illuminate\Http\Request;

class KondisiEksternalController extends Controller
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
        $kondisiEksternal = KondisiEksternal::where('periode_id', $this->periodeId)->first();
        return view('pages.kondisi_eksternal.index', compact('kondisiEksternal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $content = $request->input('content');
        $newKondisiEksternal = new KondisiEksternal();
        $newKondisiEksternal->periode_id = $this->periodeId;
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
