<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\MisiController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\PublicTentangController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\VisiController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

// Route chatbot
Route::post('/gemini-chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home.index');

// Routes publik
Route::get('kontak', [KontakController::class, 'showContact'])->name('kontak');
Route::post('pesan', [PesanController::class, 'store'])->name('pesan.store');
Route::get('berita', [BeritaController::class, 'index'])->name('berita');
Route::get('berita/{id}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('galeri', [GaleriController::class, 'userIndex'])->name('galeri');
Route::get('galeri/{id}', [GaleriController::class, 'show'])->name('galeri.show');
Route::get('tentang', [PublicTentangController::class, 'index'])->name('tentang');

// Routes autentikasi dan dashboard
Route::middleware('auth')->group(function () {
    // Dashboard default Breeze (opsional, bisa diarahkan ke dashboard/pesan)
    Route::get('/dashboard', function () {
        return redirect()->route('dashboard.pesan.index');
    })->middleware(['verified'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes untuk dashboard pesan
    Route::get('dashboard/pesan', [PesanController::class, 'index'])->name('dashboard.pesan.index');
    Route::post('dashboard/pesan/{pesan}/reply', [PesanController::class, 'reply'])->name('dashboard.pesan.reply');

    // Routes untuk berita
    Route::get('dashboardberita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('dashboardberita/create', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('dashboardberita', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('dashboardberita/{id}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('dashboardberita/{id}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('dashboardberita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');

    // Routes untuk galeri
    Route::get('dashboardgaleri', [GaleriController::class, 'index'])->name('galeri.index');
    Route::get('dashboardgaleri/create', [GaleriController::class, 'create'])->name('galeri.create');
    Route::post('dashboardgaleri', [GaleriController::class, 'store'])->name('galeri.store');
    Route::get('dashboardgaleri/{galeri}/edit', [GaleriController::class, 'edit'])->name('galeri.edit');
    Route::put('dashboardgaleri/{galeri}', [GaleriController::class, 'update'])->name('galeri.update');
    Route::delete('dashboardgaleri/{galeri}', [GaleriController::class, 'destroy'])->name('galeri.destroy');

    // Routes untuk misi
    Route::get('dashboardmisi', [MisiController::class, 'index'])->name('misi.index');
    Route::get('dashboardmisi/create', [MisiController::class, 'create'])->name('misi.create');
    Route::post('dashboardmisi', [MisiController::class, 'store'])->name('misi.store');
    Route::get('dashboardmisi/{id}/edit', [MisiController::class, 'edit'])->name('misi.edit');
    Route::put('dashboardmisi/{id}', [MisiController::class, 'update'])->name('misi.update');
    Route::delete('dashboardmisi/{id}', [MisiController::class, 'destroy'])->name('misi.destroy');

    // Routes untuk visi
    Route::get('dashboardvisi', [VisiController::class, 'index'])->name('visi.index');
    Route::get('dashboardvisi/create', [VisiController::class, 'create'])->name('visi.create');
    Route::post('dashboardvisi', [VisiController::class, 'store'])->name('visi.store');
    Route::get('dashboardvisi/{id}/edit', [VisiController::class, 'edit'])->name('visi.edit');
    Route::put('dashboardvisi/{id}', [VisiController::class, 'update'])->name('visi.update');
    Route::delete('dashboardvisi/{id}', [VisiController::class, 'destroy'])->name('visi.destroy');

    // Routes untuk tentang
    Route::get('dashboardtentang', [TentangController::class, 'index'])->name('tentang.index');
    Route::get('dashboardtentang/create', [TentangController::class, 'create'])->name('tentang.create');
    Route::post('dashboardtentang', [TentangController::class, 'store'])->name('tentang.store');
    Route::get('dashboardtentang/{id}/edit', [TentangController::class, 'edit'])->name('tentang.edit');
    Route::put('dashboardtentang/{id}', [TentangController::class, 'update'])->name('tentang.update');
    Route::delete('dashboardtentang/{id}', [TentangController::class, 'destroy'])->name('tentang.destroy');

    // Routes untuk home
    Route::get('dashboardhome', [HomeController::class, 'index'])->name('dashboard.home');

    // Routes untuk kontak di dashboard
    //Route::get('dashboardkontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::resource('dashboard/kontak', KontakController::class)->only([
        'index', 'create', 'store', 'edit', 'update', 'destroy'
    ])->names([
        'index' => 'kontak.index',
        'create' => 'kontak.create',
        'store' => 'kontak.store',
        'edit' => 'kontak.edit',
        'update' => 'kontak.update',
        'destroy' => 'kontak.destroy',
    ]);
});

require __DIR__.'/auth.php';