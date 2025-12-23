<?php

namespace App\Http\Controllers;

use App\Models\Misi;
use App\Models\Visi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class MisiController extends Controller
{
    public function create()
    {
        return view('tentang.misi.createmisi');
    }

    public function store(Request $request)
    {
        Log::info('Form Data Received:', $request->all());

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'image' => 'nullable|image|max:51200',
            'text' => 'required|string',
        ]);

        Log::info('Validated Data:', $validated);

        try {
            $imagePath = $request->file('image')->store('misi', 'public');

            Log::info('Image Path:', ['image' => $imagePath]);

            $misi = Misi::create([
                'tanggal' => $request->tanggal,
                'image' => $imagePath,
                'text' => $request->text,
            ]);

            Log::info('Saved Misi Data:', $misi->toArray());

            return redirect()->route('tentang.index')->with('success', 'Data Misi berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error Saving Misi:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $misi = Misi::findOrFail($id);
        return view('tentang.misi.editmisi', compact('misi'));
    }

    public function update(Request $request, $id)
    {
        $misi = Misi::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'image' => 'nullable|image|max:51200',
            'text' => 'required|string',
        ]);

        $data = [
            'tanggal' => $request->tanggal,
            'text' => $request->text,
        ];

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($misi->image);
            $data['image'] = $request->file('image')->store('misi', 'public');
        }

        $misi->update($data);

        return redirect()->route('tentang.index')->with('success', 'Data Misi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $misi = Misi::findOrFail($id);
        Storage::disk('public')->delete($misi->image);
        $misi->delete();

        return redirect()->route('tentang.index')->with('success', 'Data Misi berhasil dihapus.');
    }
    
    public function show()
    {
        $misi = Misi::orderBy('created_at', 'desc')->first();
        if (!$misi) {
            $misi = new Misi([
                'text' => 'Default Text',
                'image' => 'misi/placeholder1.jpg',
            ]);
        }
        return view('tentang', compact('misi')); 
    }
}