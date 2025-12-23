@extends('layouts.app')

@section('title', 'Kontak')

@section('header-title', 'KONTAK KAMI')

@section('content')
    <section class="bg-white py-16 px-4 w-full">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-2xl font-bold mb-8">KONTAK KAMI</h2>

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pesan.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-12">
                @csrf
                <div class="flex flex-col gap-4">
                    <div>
                        <input type="text" 
                            name="nama" 
                            placeholder="Nama" 
                            value="{{ old('nama') }}"
                            class="border rounded-lg px-4 py-3 w-full @error('nama') border-red-500 @enderror" />
                        @error('nama')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <input type="email" 
                            name="email" 
                            placeholder="Email" 
                            value="{{ old('email') }}"
                            class="border rounded-lg px-4 py-3 w-full @error('email') border-red-500 @enderror" />
                        @error('email')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <input type="text" 
                            name="subjek" 
                            placeholder="Subjek" 
                            value="{{ old('subjek') }}"
                            class="border rounded-lg px-4 py-3 w-full @error('subjek') border-red-500 @enderror" />
                        @error('subjek')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div>
                    <textarea name="pesan" 
                        placeholder="Pesan" 
                        class="border rounded-lg px-4 py-3 w-full h-48 md:h-full @error('pesan') border-red-500 @enderror">{{ old('pesan') }}</textarea>
                    @error('pesan')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <button type="submit"
                            class="bg-black text-white font-semibold w-full py-3 rounded-lg hover:bg-gray-800 transition">
                        KIRIM
                    </button>
                </div>
            </form>

            <div class="grid grid-cols-3 gap-4 text-center">
                <div>
                    <div class="bg-black text-white w-8 h-8 sm:w-12 sm:h-12 mx-auto flex items-center justify-center rounded-full mb-1 sm:mb-2">
                        <i class="fas fa-envelope text-sm sm:text-lg"></i>
                    </div>
                    <p class="font-bold text-xs sm:text-base">EMAIL</p>
                    <p class="text-[10px] sm:text-sm">{{ $kontak ? $kontak->email : 'tastyfood@gmail.com' }}</p>
                </div>
                <div>
                    <div class="bg-black text-white w-8 h-8 sm:w-12 sm:h-12 mx-auto flex items-center justify-center rounded-full mb-1 sm:mb-2">
                        <i class="fas fa-phone text-sm sm:text-lg"></i>
                    </div>
                    <p class="font-bold text-xs sm:text-base">PHONE</p>
                    <p class="text-[10px] sm:text-sm">{{ $kontak ? $kontak->phone : '+62 812 3456 7890' }}</p>
                </div>
                <div>
                    <div class="bg-black text-white w-8 h-8 sm:w-12 sm:h-12 mx-auto flex items-center justify-center rounded-full mb-1 sm:mb-2">
                        <i class="fas fa-map-marker-alt text-sm sm:text-lg"></i>
                    </div>
                    <p class="font-bold text-xs sm:text-base">LOCATION</p>
                    <p class="text-[10px] sm:text-sm">{{ $kontak ? $kontak->alamat : 'Jl. Contoh No. 123, Kota Contoh' }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="bg-gray-100 py-6">
        <div class="max-w-7xl mx-auto px-6 md:px-12 lg:px-20">
            <div class="w-full aspect-video relative">
                <iframe
                    width="600"
                    height="450"
                    style="border:0"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    class="absolute top-0 left-0 w-full h-full rounded-lg"
                    src="https://www.google.com/maps/embed/v1/place?key=AIzaSyCJkOJ6M1hVKZRk_xwYf5lSfVIILzPpSDM&q={{ $kontak ? urlencode($kontak->alamat) : urlencode('Jl. Contoh No. 123, Kota Contoh') }}">
                </iframe>
            </div>
        </div>
    </section>
@endsection