<?php

namespace App\Http\Controllers;

use App\Models\Jenislapangan;
use Illuminate\Http\Request;

class JenislapanganController extends Controller
{
    public function index()
    {
        $jenislapangans = Jenislapangan::all();
        return view('jenislapangans.index', compact('jenislapangans'));
    }

    public function create()
    {
        return view('jenislapangans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|max:255',
            'deskripsi' => 'required|max:255',
        ]);

        Jenislapangan::create($validated);

        return redirect()->route('jenislapangans.index');
    }

    public function show($id)
    {
        $jenislapangans = Jenislapangan::findOrFail($id);
        return view('jenislapangans.show', compact('jenislapangans'));
    }

    public function edit($id)
    {
        $jenislapangans = Jenislapangan::findOrFail($id);
        return view('jenislapangans.edit', compact('jenislapangans'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|max:255',
            'deskripsi' => 'required|max:255',
        ]);

        $jenislapangans = Jenislapangan::findOrFail($id);
        $jenislapangans->update($validated);

        return redirect()->route('jenislapangans.index');
    }

    public function destroy($id)
    {
        Jenislapangan::findOrFail($id)->delete();

        return redirect()->route('jenislapangans.index');
    }
}