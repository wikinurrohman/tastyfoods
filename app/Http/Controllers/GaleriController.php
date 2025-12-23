<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::orderBy('created_at', 'desc')->get();
        return view('galeri.index', compact('galeris'));
    }

    public function userIndex()
    {
        $galeris = Galeri::all(); 
        return view('galeri', compact('galeris')); // Untuk user: galeri.blade.php
    }

    public function create()
    {
        return view('galeri.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:51200',
        //'description' => 'nullable|string',
        'tanggal' => 'required|date', // Wajib diisi karena NOT NULL
    ]);

    $path = $request->file('image')->store('galeris', 'public');

    Galeri::create([
        'judul' => $request->judul,
        'image' => $path,
        //'description' => $request->description,
        'tanggal' => $request->tanggal, // Ambil dari input formulir
    ]);

    return redirect()->route('galeri.index')->with('success', 'Galeri berhasil ditambahkan');
}

    public function edit(Galeri $galeri)
    {
        return view('galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'judul' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:51200',
        ]);

        $data = $request->only(['tanggal', 'judul']);

        if ($request->hasFile('image')) {
            if ($galeri->image) {
                Storage::disk('public')->delete($galeri->image);
            }
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $galeri->update($data);

        return redirect()->route('galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        if ($galeri->image) {
            Storage::disk('public')->delete($galeri->image);
        }
        $galeri->delete();

        return redirect()->route('galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}