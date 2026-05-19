<?php

namespace App\Http\Controllers;

use App\Models\Pensil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PensilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pensils = Pensil::latest()->get();
        return view('pensil.index', compact('pensils'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pensil.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pensil' => 'required',
            'merk' => 'required',
            'jenis' => 'required',
            'jumlah' => 'required|numeric',
            'gambar' => 'image|mimes:jpg,jpeg,png|max:10240'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        Pensil::create($data);

        return redirect()->route('pensil.index')->with('success', 'Pensil berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pensil $pensil)
    {
        return view('pensil.show', compact('pensil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pensil $pensil)
    {
        return view('pensil.edit', compact('pensil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pensil $pensil)
    {
        $request->validate([
            'nama_pensil' => 'required',
            'merk' => 'required',
            'jenis' => 'required',
            'jumlah' => 'required|numeric',
            'gambar' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($pensil->gambar) {
                Storage::disk('public')->delete($pensil->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        $pensil->update($data);

        return redirect()->route('pensil.index')->with('success', 'Pensil berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pensil $pensil)
    {
        if ($pensil->gambar) {
            Storage::disk('public')->delete($pensil->gambar);
        }

        $pensil->delete();

        return redirect()->route('pensil.index')->with('success', 'Pensil berhasil dihapus');
    }
}