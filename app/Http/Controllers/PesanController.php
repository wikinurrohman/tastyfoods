<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\BalasanPesan;

class PesanController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ], [
            'nama.required' => 'Nama harus diisi.',
            'nama.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'subjek.required' => 'Subjek harus diisi.',
            'subjek.max' => 'Subjek maksimal 255 karakter.',
            'pesan.required' => 'Pesan harus diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Pesan::create($request->only(['nama', 'email', 'subjek', 'pesan']));

        return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
    }

    public function index()
    {
        $pesans = Pesan::latest()->get();
        return view('dashboard.index', compact('pesans'));
    }

    public function reply(Request $request, Pesan $pesan)
    {
        $validator = Validator::make($request->all(), [
            'balasan' => 'required|string',
        ], [
            'balasan.required' => 'Balasan harus diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $pesan->update([
            'balasan' => $request->balasan,
            'dibalas' => true,
            'dibalas_pada' => now(),
        ]);

        Mail::to($pesan->email)->send(new BalasanPesan($pesan, $request->balasan));

        return redirect()->route('dashboard.pesan.index')->with('success', 'Balasan berhasil dikirim!');
    }
}