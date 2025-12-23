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
            Tambah Kontak
        </h1>

        <p class="mt-2 text-sm sm:text-base text-white/80">
            Kelola konten kontak dengan mudah dan cepat.
        </p>
        </div>
    </div>

    <!-- Form Section -->
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 sm:p-6">
    <form action="{{ route('kontak.store') }}" method="POST" class="space-y-6" id="kontakForm">
        @csrf
        
        <div>
            <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
            <input type="date" 
                name="tanggal" 
                id="tanggal" 
                value="{{ old('tanggal') }}" 
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" 
                required 
                aria-describedby="tanggal-error">
            @error('tanggal')
                <span id="tanggal-error" class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" 
                name="email" 
                id="email" 
                value="{{ old('email') }}" 
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" 
                required 
                aria-describedby="email-error">
            @error('email')
                <span id="email-error" class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
            <input type="tel" 
                name="phone" 
                id="phone" 
                value="{{ old('phone') }}" 
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" 
                required 
                pattern="[0-9+]+" 
                aria-describedby="phone-error">
            @error('phone')
                <span id="phone-error" class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
            <textarea name="alamat" 
                id="alamat" 
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" 
                required 
                rows="4" 
                aria-describedby="alamat-error">{{ old('alamat', '') }}</textarea>
            @error('alamat')
                <span id="alamat-error" class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
            <button type="button" 
                onclick="updateMap()"
                class="mt-2 w-full sm:w-auto bg-yellow-500 text-white px-4 py-2 rounded-md hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2"
                aria-label="Cek lokasi alamat di peta">
                Cek Peta
            </button>
            <span id="map-error" class="text-red-500 text-sm mt-1 hidden">Silakan masukkan alamat terlebih dahulu.</span>
        </div>

        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="w-full aspect-video relative">
                <iframe
                    id="map-iframe"
                    style="border:0"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    class="absolute top-0 left-0 w-full h-full rounded-lg"
                    src="https://www.google.com/maps/embed/v1/place?key=AIzaSyCJkOJ6M1hVKZRk_xwYf5lSfVIILzPpSDM&q={{ urlencode('Jl. Ahmad Yani No. 123') }}">
                </iframe>
            </div>
        </div>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('kontak.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition duration-300">
            ← Kembali
            </a>
            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Simpan</button>
        </div>
    </form>
</div> 

<script>
function updateMap() {
    const alamatInput = document.getElementById('alamat').value.trim();
    const mapError = document.getElementById('map-error');
    if (!alamatInput) {
        mapError.classList.remove('hidden');
        return;
    }
    mapError.classList.add('hidden');
    const encodedAlamat = encodeURIComponent(alamatInput);
    const iframe = document.getElementById('map-iframe');
    iframe.src = `https://www.google.com/maps/embed/v1/place?key=AIzaSyCJkOJ6M1hVKZRk_xwYf5lSfVIILzPpSDM&q=${encodedAlamat}`;
}
</script>
@endsection