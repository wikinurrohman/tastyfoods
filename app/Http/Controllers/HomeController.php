<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri; // Tambahkan impor untuk model Galeri
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 5 berita terbaru
        $beritas = Berita::orderBy('updated_at', 'desc')->take(5)->get();

        // Ambil 6 galeri terbaru
        $galeris = Galeri::orderBy('created_at', 'desc')->take(6)->get();

        return view('home', compact('beritas', 'galeris'));
    }

    public function welcome()
    {
        $beritas = Berita::latest()->take(5)->get(); // Data untuk halaman welcome
        $galeris = Galeri::latest()->take(6)->get();
        return view('welcome', compact('beritas', 'galeris'));
    }
}