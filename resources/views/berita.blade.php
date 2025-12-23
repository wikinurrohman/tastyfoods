@extends('layouts.app')

@section('title', 'Berita')

@section('header-title', 'BERITA KAMI')

@section('content')
    <!-- Section Utama -->
    <section class="w-full bg-[#f5f5f5] font-sans py-20 px-6 pb-16">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center sm:items-stretch gap-8">
        <div class="w-full">
            <img alt="{{ $latestBerita->judul ?? 'Berita Terbaru' }}" 
                class="rounded-2xl object-cover w-full h-48 sm:h-[500px]"
                src="{{ $latestBerita && $latestBerita->image ? asset('storage/' . $latestBerita->image) : asset('asset/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg') }}" />
        </div>
        <div class="w-full flex flex-col justify-center mt-4 sm:mt-0">
            <h2 class="font-bold text-base sm:text-lg mb-3 uppercase">
                {{ $latestBerita->judul ?? 'APA SAJA MAKANAN KHAS NUSANTARA?' }}
            </h2>
            <p class="text-sm text-gray-600 mb-3 leading-relaxed">
                {{ $latestBerita ? Str::limit($latestBerita->isi_berita, 400) : 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo...' }}
            </p>
            <div class="text-center sm:text-left">
                <a href="{{ $latestBerita ? route('berita.show', $latestBerita->id) : '/' }}">
                    <button class="bg-black text-white text-sm font-extrabold uppercase px-20 py-4 hover:bg-gray-800 transition duration-200" type="button">
                        BACA SELENGKAPNYA
                    </button>
                </a>
            </div>
        </div>
    </div>
</section>

    <!-- Section Berita Lainnya -->
    <section class="bg-white py-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="py-10 sm:py-10">
                <h3 class="font-bold text-base sm:text-lg md:text-3xl uppercase">
                    BERITA LAINNYA
                </h3>
            </div>
            <div id="berita-container" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-5 pb-8">
                @forelse ($otherBeritas as $berita)
                    @include('berita.berita-item', ['berita' => $berita])
                @empty
                    <p class="col-span-full text-center text-gray-600">Tidak ada berita lain tersedia.</p>
                @endforelse
            </div>
            <!-- Paginasi -->
            <div class="my-10 flex justify-center">
                {{ $otherBeritas->links('vendor.pagination.custom') }}
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <!-- Script untuk load more atau lainnya -->
@endsection