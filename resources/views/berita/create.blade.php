@extends('layouts.sidebar-layout')

@section('styles')
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #e5e7eb;
        }
        ::-webkit-scrollbar-thumb {
            background: #4f46e5;
            border-radius: 4px;
        }
        /* Dark Mode Scrollbar */
        .dark ::-webkit-scrollbar-track {
            background: #1f2937;
        }
        .dark ::-webkit-scrollbar-thumb {
            background: #6366f1;
        }
    </style>
@endsection

@section('content')
    <!-- Header -->
    <div class="relative px-4 sm:px-6 lg:px-8 py-10 rounded-lg shadow-lg mb-8 overflow-hidden">

    <!-- Background Image -->
    <img src="{{ asset('asset/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}"
        alt="Header Image"
        class="absolute inset-0 w-full h-full object-cover">

    <!-- Overlay (gelap supaya teks kebaca) -->
    <div class="absolute inset-0 bg-black/50"></div>

    <!-- Content -->
    <div class="relative z-10 text-white">
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold leading-tight text-white">
            Tambah Konten Berita
        </h1>

        <p class="mt-2 text-sm sm:text-base text-white/80">
            Kelola konten Berita dengan mudah dan cepat.
        </p>
        </div>
    </div>

    <!-- Form Section -->
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 sm:p-6">
        <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('tanggal')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="judul" class="block text-sm font-medium text-gray-700">Judul</label>
                <input type="text" name="judul" id="judul" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('judul')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="isi_berita" class="block text-sm font-medium text-gray-700">Isi Berita</label>
                <textarea name="isi_berita" id="isi_berita" rows="5" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required></textarea>
                @error('isi_berita')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-700">Gambar (Maks 50 MB)</label>
                <input type="file" name="image" id="image" class="mt-1 block w-full" accept="image/*" required>
                @error('image')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('berita.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition duration-300">
                    ← Kembali
                </a>
                <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Simpan</button>
            </div>
        </form>
    </div>
@endsection