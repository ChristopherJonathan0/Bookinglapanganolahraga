<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'          => 'required|max:255',
            'email'         => 'required|email|max:255',
            'password'      => 'required|min:8|max:255',
            'nohp'          => 'required|max:255',
            'olahraga' => 'required|max:255',
        ]);

        User::create([
            'nama'     => $validated['nama'],
            'email'    => $validated['email'],
            'password' => $validated['password'],
            'nohp'     => $validated['nohp'],
            'olahraga' => $validated['olahraga'],
        ]);
        return redirect('/')->with('success', 'User berhasil ditambahkan!');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama'          => 'required|max:255',
            'email'         => 'required|email|max:255|unique:users,email,' . $id,
            'password'      => 'nullable|min:8|max:255',
            'nohp'          => 'required|max:255',
            'olahraga' => 'required|max:255',
        ]);
        $user = User::findOrFail($id);
        $user->update($validated);
        return redirect()->route('user.index');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('user.index');
    }
}