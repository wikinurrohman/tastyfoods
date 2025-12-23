@extends('layouts.app')

@section('title', 'Tentang')

@section('header-title', 'TENTANG KAMI')

@section('content')
    <!-- Section 1 -->
    @if($tentang)
    <section class="w-full bg-[#f5f5f5] font-sans py-12">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 md:px-10 flex flex-col md:flex-row md:items-center md:space-x-12">
            <div class="md:w-1/2 max-w-lg">
                <h3 class="font-bold text-base md:text-lg mb-3">{{ $tentang->judul}}</h3>
                <p class="text-xs md:text-sm font-bold mb-3 leading-relaxed">
                    {{ $tentang->text_bold}}
                </p>
                <p class="text-xs md:text-sm font-normal leading-relaxed">
                    {{ $tentang->text}}
                </p>
            </div>
            <div class="md:w-1/2 flex space-x-1 mt-6 md:mt-0">
                <img src="{{ Storage::url($tentang->image1) }}" class="rounded-xl object-cover w-1/2 h-[400px]">
                <img src="{{ Storage::url($tentang->image2) }}" class="rounded-xl object-cover w-1/2 h-[400px]">
            </div>
        </div>
    </section>
    @endif

    <!-- Section 2 -->
    <section class="w-full bg-white py-20 font-sans">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 md:px-10 space-y-24">

            <!-- VISI -->
            @if($visi)
            <div class="flex flex-col md:flex-row md:items-center md:space-x-12">

                <!-- Gambar 2 kolom -->
                <div class="w-full md:w-1/2 flex space-x-1 mb-6 md:mb-0">
                    <img src="{{ Storage::url($visi->image1) }}" class="w-1/2 h-[300px] sm:h-[340px] rounded-xl object-cover">
                    <img src="{{ Storage::url($visi->image2) }}" class="w-1/2 h-[300px] sm:h-[340px] rounded-xl object-cover">
                </div>

                <!-- Konten VISI -->
                <div class="w-full md:w-1/2">
                    <h3 class="font-bold text-base md:text-lg mb-3">VISI</h3>
                    <p class="text-xs md:text-sm font-normal leading-relaxed">
                        {{ $visi->text }}
                    </p>
                </div>
            </div>
            @endif

            <!-- MISI -->
            @if($misi)
            <div class="flex flex-col md:flex-row md:items-center md:space-x-12">

                <!-- Konten MISI -->
                <div class="w-full md:w-1/2 order-2 md:order-1">
                    <h3 class="font-bold text-base md:text-lg mb-3 pt-6 md:pt-0">MISI</h3>
                    <p class="text-xs md:text-sm font-normal leading-relaxed">
                        {{ $misi->text }}
                    </p>
                </div>

                <!-- Gambar MISI -->
                <div class="w-full md:w-1/2 order-1 md:order-2 flex justify-center">
                    <img src="{{ Storage::url($misi->image) }}" class="w-full h-[300px] sm:h-[340px] rounded-xl object-cover">
                </div>
            </div>
            @endif
        </div>
    </section>
@endsection