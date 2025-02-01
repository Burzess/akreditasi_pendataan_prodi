<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KataPengantar;

class KataPengantarController extends Controller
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
        $kataPengantar = KataPengantar::where('periode_id', $this->periodeId)->first();
        return view('pages.kata_pengantar', compact('kataPengantar'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $content = $request->input('content');
        $newKataPengantar = new KataPengantar();
        $newKataPengantar->periode_id = $this->periodeId;
        $newKataPengantar->content = $content;
        $newKataPengantar->save();

        return redirect()->route('kataPengantar.index');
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
}
