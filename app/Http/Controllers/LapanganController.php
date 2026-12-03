<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::all();
        return view('lapangans.index', compact('lapangans'));
    }

    public function create()
    {
        return view('lapangans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|max:255',
            'lokasi' => 'required|max:255',
            'harga_per_jam' => 'required|max:255',
            'status' => 'required|max:255',
        ]);

        Lapangan::create($validated);

        return redirect()->route('lapangans.index');
    }

    public function show($id)
    {
        $lapangans = Lapangan::findOrFail($id);
        return view('lapangans.show', compact('lapangans'));
    }

    public function edit($id)
    {
        $lapangans = Lapangan::findOrFail($id);
        return view('lapangans.edit', compact('lapangans'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|max:255',
            'lokasi' => 'required|max:255',
            'harga_per_jam' => 'required|max:255',
            'status' => 'required|max:255',
        ]);

        $lapangans = Lapangan::findOrFail($id);
        $lapangans->update($validated);

        return redirect()->route('lapangans.index');
    }

    public function destroy($id)
    {
        Lapangan::findOrFail($id)->delete();

        return redirect()->route('lapangans.index');
    }
}