<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tentang;
use App\Models\Visi;
use App\Models\Misi;

class PublicTentangController extends Controller
{
    public function index()
    {
        $tentang = Tentang::latest()->first();
        $visi = Visi::latest()->first();
        $misi = Misi::latest()->first();

        return view('tentang', compact('tentang', 'visi', 'misi'));
    }
}
