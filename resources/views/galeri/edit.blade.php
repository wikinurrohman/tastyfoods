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
            Edit Konten Galeri
        </h1>

        <p class="mt-2 text-sm sm:text-base text-white/80">
            Kelola konten Galeri dengan mudah dan cepat.
        </p>
        </div>
    </div>

    <!-- Form Section -->
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 sm:p-8">
        <form action="{{ route('galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="tanggal" class="block text-sm font-medium text-gray-600">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="{{ $galeri->tanggal }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('tanggal')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="judul" class="block text-sm font-medium text-gray-600">Judul</label>
                <input type="text" name="judul" id="judul" value="{{ $galeri->judul }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('judul')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-600">Gambar (Maks 50 MB)</label>
                <input type="file" name="image" id="image" class="mt-1 block w-full" accept="image/*">
                @if ($galeri->image)
                    <img src="{{ asset('storage/' . $galeri->image) }}" alt="Current Image" class="mt-2 w-24 h-24 object-cover">
                @endif
                @error('image')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>
            <!-- Buttons -->
                <div class="flex items-center justify-between mt-6">
                    <a href="{{ route('galeri.index') }}" 
                        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200 flex items-center">
                        ← Kembali
                    </a>
                    <button type="submit" 
                        class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600 transition duration-200 flex items-center">    
                        Perbarui
                    </button>
                </div>
        </form>
    </div>

    @section('scripts')
        <script>
            document.getElementById('image').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file && file.size > 50 * 1024 * 1024) { // 50 MB dalam bytes
                    alert('Ukuran file terlalu besar! Maksimum 50 MB.');
                    e.target.value = ''; // Reset input file
                }
            });
        </script>
    @endsection
@endsection