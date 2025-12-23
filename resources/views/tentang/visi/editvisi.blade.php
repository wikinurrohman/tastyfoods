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
            Edit Konten Visi
        </h1>

        <p class="mt-2 text-sm sm:text-base text-white/80">
            Kelola konten Tentang, Visi, dan Misi dengan mudah dan cepat.
        </p>
        </div>
    </div>
    
    <!-- Form Section -->
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 sm:p-8">
                <div class="p-6">
                    @if (session('error'))
                        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form action="{{ route('visi.update', $visi->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $visi->tanggal) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @error('tanggal')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="image1" class="block text-sm font-medium text-gray-700">Image 1</label>
                            <input type="file" name="image1" id="image1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @if ($visi->image1)
                                <img src="{{ Storage::url($visi->image1) }}" alt="Current Image 1" class="mt-2 w-32 h-32 object-cover">
                            @endif
                            @error('image1')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="image2" class="block text-sm font-medium text-gray-700">Image 2</label>
                            <input type="file" name="image2" id="image2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @if ($visi->image2)
                                <img src="{{ Storage::url($visi->image2) }}" alt="Current Image 2" class="mt-2 w-32 h-32 object-cover">
                            @endif
                            @error('image2')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="text" class="block text-sm font-medium text-gray-700">Text</label>
                            <textarea name="text" id="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('text', $visi->text) }}</textarea>
                            @error('text')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="flex items-center justify-between mt-6">
                            <a href="{{ route('tentang.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition duration-300">
                                ← Kembali
                            </a>
                            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Perbarui</button>
                        </div>
                    </form>
                </div>
    </div>
@endsection
