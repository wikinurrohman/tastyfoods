<?php

namespace App\Http\Controllers;

use App\Models\Tentang;
use App\Models\Visi;
use App\Models\Misi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class TentangController extends Controller
{
    public function index()
    {
        $tentangs = Tentang::all();
        $visis = Visi::all();
        $misis = Misi::all();
        return view('tentang.index', compact('tentangs', 'visis', 'misis'));
    }

    public function create()
    {
        return view('tentang.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'tanggal' => 'required|date',
                'judul' => 'required|string',
                'text_bold' => 'required|string',
                'text' => 'required|string',
                'image1' => 'nullable|image|max:51200',
                'image2' => 'nullable|image|max:51200',
            ]);

            $image1Path = $request->file('image1')->store('tentang', 'public');
            $image2Path = $request->file('image2')->store('tentang', 'public');

            Tentang::create([
                'tanggal' => $request->tanggal,
                'judul' => $request->judul,
                'text_bold' => $request->text_bold,
                'text' => $request->text,
                'image1' => $image1Path,
                'image2' => $image2Path,
            ]);

            return redirect()->route('tentang.index')->with('success', 'Data berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan data Tentang: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    public function edit($id)
    {
        $tentang = Tentang::findOrFail($id);
        return view('tentang.edit', compact('tentang'));
    }

    public function update(Request $request, $id)
    {
        try {
            $tentang = Tentang::findOrFail($id);

            $validated = $request->validate([
                'tanggal' => 'required|date',
                'judul' => 'required|string',
                'text_bold' => 'required|string',
                'text' => 'required|string',
                'image1' => 'nullable|image|max:51200',
                'image2' => 'nullable|image|max:51200',
            ]);

            $data = [
                'tanggal' => $request->tanggal,
                'judul' => $request->judul,
                'text_bold' => $request->text_bold,
                'text' => $request->text,
            ];

            if ($request->hasFile('image1')) {
                Storage::disk('public')->delete($tentang->image1);
                $data['image1'] = $request->file('image1')->store('tentang', 'public');
            }

            if ($request->hasFile('image2')) {
                Storage::disk('public')->delete($tentang->image2);
                $data['image2'] = $request->file('image2')->store('tentang', 'public');
            }

            $tentang->update($data);

            return redirect()->route('tentang.index')->with('success', 'Data berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui data Tentang: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data. Silakan coba lagi.');
        }
    }

    public function destroy($id)
    {
        try {
            $tentang = Tentang::findOrFail($id);
            Storage::disk('public')->delete([$tentang->image1, $tentang->image2]);
            $tentang->delete();

            return redirect()->route('tentang.index')->with('success', 'Data berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus data Tentang: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data. Silakan coba lagi.');
        }
    }

    public function show()
    {
        $tentang = Tentang::orderBy('created_at', 'desc')->first();
        if (!$tentang) {
            $tentang = new Tentang([
                'tanggal' => now()->toDateString(),
                'judul' => 'Default Judul',
                'text_bold' => 'Default Text Bold',
                'text' => 'Default Text',
                'image1' => 'tentang/placeholder1.jpg',
                'image2' => 'tentang/placeholder2.jpg',
            ]);
        }
        $visis = Visi::all();
        $misis = Misi::all();
        return view('tentang', compact('tentang', 'visis', 'misis'));
    }
}