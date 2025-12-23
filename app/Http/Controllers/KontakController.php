<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KontakController extends Controller
{
    public function showContact()
    {
        // Ambil kontak terbaru berdasarkan created_at atau id
        $kontak = Kontak::latest()->first();
        return view('kontak', compact('kontak'));
    }
    public function index()
    {
        $kontaks = Kontak::all();
        return view('kontak.index', compact('kontaks'));
    }

    public function create()
    {
        return view('kontak.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
            'email' => 'required|email|unique:kontaks,email',
            'phone' => 'required|regex:/^[0-9+]+$/',
            'alamat' => 'required|string|min:5',
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor telepon harus diisi.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka dan tanda +.',
            'alamat.required' => 'Alamat harus diisi.',
            'alamat.min' => 'Alamat harus minimal 5 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Kontak::create($request->only(['tanggal', 'email', 'phone', 'alamat']));

        return redirect()->route('kontak.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function edit(Kontak $kontak)
    {
        return view('kontak.edit', compact('kontak'));
    }

    public function update(Request $request, Kontak $kontak)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
            'email' => 'required|email|unique:kontaks,email,' . $kontak->id,
            'phone' => 'required|regex:/^[0-9+]+$/',
            'alamat' => 'required|string|min:5',
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor telepon harus diisi.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka dan tanda +.',
            'alamat.required' => 'Alamat harus diisi.',
            'alamat.min' => 'Alamat harus minimal 5 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $kontak->update($request->only(['tanggal', 'email', 'phone', 'alamat']));

        return redirect()->route('kontak.index')->with('success', 'Kontak berhasil diperbarui.');
    }

    public function destroy(Kontak $kontak)
    {
        $kontak->delete();
        return redirect()->route('kontak.index')->with('success', 'Kontak berhasil dihapus.');
    }
}