<?php

namespace App\Http\Controllers;

use App\Models\Visi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VisiController extends Controller
{
    public function create()
    {
        return view('tentang.visi.createvisi'); // Perbaiki path menjadi 'tentang.visi.createvisi'
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'image1' => 'nullable|image|max:51200',
            'image2' => 'nullable|image|max:51200',
            'text' => 'required|string',
        ]);

        $image1Path = $request->file('image1')->store('visi', 'public');
        $image2Path = $request->file('image2')->store('visi', 'public');

        Visi::create([
            'tanggal' => $request->tanggal,
            'image1' => $image1Path,
            'image2' => $image2Path,
            'text' => $request->text,
        ]);

        return redirect()->route('tentang.index')->with('success', 'Data Visi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $visi = Visi::findOrFail($id);
        return view('tentang.visi.editvisi', compact('visi')); // Perbaiki path menjadi 'tentang.visi.editvisi'
    }

    public function update(Request $request, $id)
    {
        $visi = Visi::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'image1' => 'nullable|image|max:51200',
            'image2' => 'nullable|image|max:51200',
            'text' => 'required|string',
        ]);

        $data = [
            'tanggal' => $request->tanggal,
            'text' => $request->text,
        ];

        if ($request->hasFile('image1')) {
            Storage::disk('public')->delete($visi->image1);
            $data['image1'] = $request->file('image1')->store('visi', 'public');
        }

        if ($request->hasFile('image2')) {
            Storage::disk('public')->delete($visi->image2);
            $data['image2'] = $request->file('image2')->store('visi', 'public');
        }

        $visi->update($data);

        return redirect()->route('tentang.index')->with('success', 'Data Visi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $visi = Visi::findOrFail($id);
        Storage::disk('public')->delete([$visi->image1, $visi->image2]);
        $visi->delete();

        return redirect()->route('tentang.index')->with('success', 'Data Visi berhasil dihapus.');
    }

    public function show()
    {
        $visi = Visi::orderBy('created_at', 'desc')->first();
        if (!$visi) {
            $visi = new Visi([
                'text' => 'Default Text',
                'image1' => 'visi/placeholder1.jpg',
                'image2' => 'visi/placeholder2.jpg',
            ]);
        }
        return view('tentang', compact('visi')); 
    }
}