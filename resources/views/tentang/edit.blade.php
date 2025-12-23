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
            Edit Konten Tentang
        </h1>

        <p class="mt-2 text-sm sm:text-base text-white/80">
            Kelola konten Tentang, Visi, dan Misi dengan mudah dan cepat.
        </p>
        </div>
    </div>

    <!-- Form Section -->
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 sm:p-8">
            <form action="{{ route('tentang.update', $tentang->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Tanggal -->
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ $tentang->tanggal }}" 
                        lass="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500 dark:bg-gray-800 dark:text-gray-300 @error('tanggal') border-red-500 @enderror" 
                        required>
                    @error('tanggal')
                        <p class="mt-2 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Judul -->
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Judul</label>
                    <textarea name="judul" id="judul" 
                        class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500 dark:bg-gray-800 dark:text-gray-300 @error('judul') border-red-500 @enderror" 
                        rows="4" required>{{ $tentang->judul }}</textarea>
                    @error('judul')
                        <p class="mt-2 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Text Bold -->
                <div>
                    <label for="text_bold" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Text Bold</label>
                    <textarea name="text_bold" id="text_bold" 
                        class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500 dark:bg-gray-800 dark:text-gray-300 @error('text_bold') border-red-500 @enderror" 
                        rows="4" required>{{ $tentang->text_bold }}</textarea>
                    @error('text_bold')
                        <p class="mt-2 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Text -->
                <div>
                    <label for="text" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Text</label>
                    <textarea name="text" id="text" 
                        class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500 dark:bg-gray-800 dark:text-gray-300 @error('text') border-red-500 @enderror" 
                        rows="6" required>{{ $tentang->text }}</textarea>
                    @error('text')
                        <p class="mt-2 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image 1 -->
                <div>
                    <label for="image1" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image 1</label>
                    <img src="{{ Storage::url($tentang->image1) }}" alt="Gambar 1" class="w-32 h-32 object-cover rounded-md shadow-sm mb-2">
                    <input type="file" name="image1" id="image1" 
                        class="mt-1 block w-full text-gray-700 dark:text-gray-300 @error('image1') border-red-500 @enderror">
                    @error('image1')
                        <p class="mt-2 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image 2 -->
                <div>
                    <label for="image2" class="block text-sm font-medium text-gray-700 dark:text-gray-300">image 2</label>
                    <img src="{{ Storage::url($tentang->image2) }}" alt="Gambar 2" class="w-32 h-32 object-cover rounded-md shadow-sm mb-2">
                    <input type="file" name="image2" id="image2" 
                        class="mt-1 block w-full text-gray-700 dark:text-gray-300 @error('image2') border-red-500 @enderror">
                    @error('image2')
                        <p class="mt-2 text-sm text-red-500 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between mt-6">
                    <a href="{{ route('tentang.index') }}" 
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
    </div>
@endsection