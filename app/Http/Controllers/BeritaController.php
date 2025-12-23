<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->is('dashboardberita')) {
            $beritas = Berita::orderBy('updated_at', 'desc')->paginate(10);
            return view('berita.index', compact('beritas'));
        }

        $latestBerita = Berita::orderBy('updated_at', 'desc')->first();
        $otherBeritas = $latestBerita 
            ? Berita::where('id', '!=', $latestBerita->id)->orderBy('updated_at', 'desc')->paginate(8)
            : Berita::orderBy('updated_at', 'desc')->paginate(8);

        return view('berita', compact('latestBerita', 'otherBeritas'));
    }

    public function loadMore(Request $request)
    {
        $page = $request->input('page', 1);
        $latestBerita = Berita::orderBy('updated_at', 'desc')->first();
        $otherBeritas = $latestBerita 
            ? Berita::where('id', '!=', $latestBerita->id)->orderBy('updated_at', 'desc')->paginate(8, ['*'], 'page', $page)
            : Berita::orderBy('updated_at', 'desc')->paginate(8, ['*'], 'page', $page);

        if ($request->ajax()) {
            $html = '';
            foreach ($otherBeritas as $berita) {
                $html .= view('berita.berita-item', compact('berita'))->render(); // Gunakan berita.berita-item
            }
            return response()->json([
                'html' => $html,
                'hasMore' => $otherBeritas->hasMorePages(),
            ]);
        }

        return response()->json(['error' => 'Permintaan tidak valid'], 400);
    }

    public function create()
    {
        return view('berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'judul' => 'required|string|max:255',
            'isi_berita' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:51200',
        ]);

        $imagePath = $request->file('image')->store('images', 'public');

        Berita::create([
            'tanggal' => $request->tanggal,
            'judul' => $request->judul,
            'isi_berita' => $request->isi_berita,
            'image' => $imagePath,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita.edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'judul' => 'required|string|max:255',
            'isi_berita' => 'required|string',
            'image' => 'nullable|image|max:51200',
        ]);

        $berita = Berita::findOrFail($id);
        $data = $request->only(['tanggal', 'judul', 'isi_berita']);

        if ($request->hasFile('image')) {
            if ($berita->image) {
                Storage::delete('public/' . $berita->image);
            }
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        $berita->update($data);
        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->image) {
            Storage::disk('public')->delete($berita->image);
        }
        $berita->delete();
        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        $otherBeritas = Berita::where('id', '!=', $id)->orderBy('updated_at', 'desc')->paginate(8);
        return view('berita.show', compact('berita', 'otherBeritas'));
    }
}