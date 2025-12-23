@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Konten utama -->
    <section class="bg-[#f5f5f5] flex flex-col md:flex-row items-center max-w-[1280px] mx-auto px-6 sm:px-20 md:px-16 py-40 md:py-40">
        <div class="md:w-1/2">
            <div class="border-b-2 border-black w-16 mb-6"></div>
            <h2 class="text-4xl font-light mb-2">HEALTHY</h2>
            <h1 class="text-5xl font-extrabold mb-6">TASTY FOOD</h1>
            <p class="text-sm font-normal mb-8 max-w-lg leading-relaxed">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo,
                dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex.
                Fusce sit amet viverra ante.
            </p>
            <div class="flex justify-center md:justify-start">
                <a href="/tentang">
                    <button class="bg-black text-white text-sm font-extrabold uppercase px-20 py-4 hover:bg-gray-800 transition duration-200" type="button">
                        TENTANG KAMI
                    </button>
                </a>
            </div>
        </div>
    </section>

    <!-- Tentang -->
    <section class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-6 sm:px-20 md:px-16 text-center">
            <h3 class="font-extrabold text-3xl mb-4">TENTANG KAMI</h3>
            <p class="text-sm max-w-xl mx-auto mb-6">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus
                ornare, augue eu rutrum commodo, dui diam convallis arcu, eget
                consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus
                ex. Fusce sit amet viverra ante.
            </p>
            <div class="border-b-2 border-black w-14 mx-auto"></div>
        </div>
    </section>

    <!-- Kotak Ikon -->
    <section class="relative w-full min-h-screen overflow-hidden">
        <div class="relative w-full h-[120vh] sm:h-full">
            <img src="{{ asset('asset/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" alt="Monika Grab"
                class="w-full h-full object-cover " />
            <div class="absolute inset-0 bg-black bg-opacity-40"></div>
            <div class="absolute inset-0 flex justify-center items-center">
                <div class="max-w-7xl mx-auto px-6 sm:px-20 md:px-16 w-full">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3 sm:gap-6 mt-12 sm:mt-0">
                        <!-- Kotak 1 -->
                        <div
                            class="bg-white px-3 sm:px-6 py-4 sm:py-8 rounded-lg shadow-md text-center relative flex flex-col items-center pt-16 sm:pt-28 pb-4 sm:pb-10 transition-transform duration-300">
                            <img src="asset/img-1.png" alt="Icon 1"
                                class="w-32 sm:w-64 md:w-64 h-32 sm:h-64 md:h-64 object-cover rounded-full absolute -top-16 sm:-top-24 md:-top-32 left-1/2 transform -translate-x-1/2" />
                            <div class="flex-grow flex flex-col justify-center">
                                <h3 class="font-bold text-lg sm:text-2xl">LOREM IPSUM</h3>
                                <p class="text-sm max-w-xl mx-auto mt-2">
                                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Dicta, aliquid? Laboriosam
                                    error
                                    exercitationem maiores sequi.
                                </p>
                            </div>
                        </div>
                        <!-- Kotak 2 -->
                        <div
                            class="bg-white px-3 sm:px-6 py-4 sm:py-8 rounded-lg shadow-md text-center relative flex flex-col items-center pt-16 sm:pt-28 pb-4 sm:pb-10 transition-transform duration-300 not:first-child mt-16 sm:mt-0">
                            <img src="{{ asset('asset/img-2.png') }}" alt="Icon 2"
                                class="w-32 sm:w-64 md:w-64 h-32 sm:h-64 md:h-64 object-cover rounded-full absolute -top-16 sm:-top-24 md:-top-32 left-1/2 transform -translate-x-1/2" />
                            <div class="flex-grow flex flex-col justify-center">
                                <h3 class="font-bold text-lg sm:text-2xl">LOREM IPSUM</h3>
                                <p class="text-sm max-w-xl mx-auto mt-2">
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Obcaecati blanditiis,
                                    dolores maxime ab
                                    rerum quia.
                                </p>
                            </div>
                        </div>
                        <!-- Kotak 3 -->
                        <div
                            class="bg-white px-3 sm:px-6 py-4 sm:py-8 rounded-lg shadow-md text-center relative flex flex-col items-center pt-16 sm:pt-28 pb-4 sm:pb-10 transition-transform duration-300 not:first-child mt-16 sm:mt-0">
                            <img src="{{ asset('asset/img-3.png') }}" alt="Icon 3"
                                class="w-32 sm:w-64 md:w-64 h-32 sm:h-64 md:h-64 object-cover rounded-full absolute -top-16 sm:-top-24 md:-top-32 left-1/2 transform -translate-x-1/2" />
                            <div class="flex-grow flex flex-col justify-center">
                                <h3 class="font-bold text-lg sm:text-2xl">LOREM IPSUM</h3>
                                <p class="text-sm max-w-xl mx-auto mt-2">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Adipisci perspiciatis
                                    suscipit dolorum,
                                    similique cupiditate at!
                                </p>
                            </div>
                        </div>
                        <!-- Kotak 4 -->
                        <div
                            class="bg-white px-3 sm:px-6 py-4 sm:py-8 rounded-lg shadow-md text-center relative flex flex-col items-center pt-16 sm:pt-28 pb-4 sm:pb-10 transition-transform duration-300 not:first-child mt-16 sm:mt-0">
                            <img src="{{ asset('asset/img-4.png') }}" alt="Icon 4"
                                class="w-32 sm:w-64 md:w-64 h-32 sm:h-64 md:h-64 object-cover rounded-full absolute -top-16 sm:-top-24 md:-top-32 left-1/2 transform -translate-x-1/2" />
                            <div class="flex-grow flex flex-col justify-center">
                                <h3 class="font-bold text-lg sm:text-2xl">LOREM IPSUM</h3>
                                <p class="text-sm max-w-xl mx-auto mt-2">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eligendi fugiat numquam,
                                    repellat enim ullam
                                    natus!
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita -->
    <section class="bg-[#f5f5f5] py-5">
        <div class="max-w-7xl mx-auto px-6 sm:px-20 md:px-16 text-center">
            <h1 class="font-extrabold text-3xl mb-4 py-5">Berita Kami</h1>
        </div>

        <div class="max-w-7xl mx-auto px-6 sm:px-20 md:px-16">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @if (isset($beritas) && $beritas->isNotEmpty())
                    @php
                        $latestBerita = $beritas->first();
                    @endphp
                    <div class="col-span-1 md:col-span-2 row-span-1 md:row-span-2 bg-white rounded-xl shadow-md overflow-hidden flex flex-col">
                        <img src="{{ $latestBerita->image ? asset('storage/' . $latestBerita->image) : asset('asset/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" alt="{{ $latestBerita->judul }}"
                            class="w-full h-40 md:h-80 object-cover">
                        <div class="p-6 flex flex-col justify-between flex-grow">
                            <div>
                                <h3 class="text-xl font-bold mb-2">{{ $latestBerita->judul }}</h3>
                                <p class="text-sm text-gray-700 mb-4">
                                    {{ Str::limit($latestBerita->isi_berita, 500) }}
                                </p>
                            </div>
                            <a href="{{ route('berita.show', $latestBerita->id) }}" class="text-yellow-500 text-sm font-semibold hover:underline">Baca selengkapnya …</a>
                        </div>
                    </div>
                    @foreach ($beritas->skip(1)->take(4) as $berita)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden flex flex-col">
                            <img src="{{ $berita->image ? asset('storage/' . $berita->image) : asset('asset/sanket-shah-SVA7TyHxojY-unsplash.jpg') }}" alt="{{ $berita->judul }}"
                                class="w-full h-40 object-cover">
                            <div class="p-4 flex flex-col justify-between flex-grow">
                                <div>
                                    <h4 class="font-bold text-lg mb-1">{{ $berita->judul }}</h4>
                                    <p class="text-sm text-gray-600">{{ Str::limit($berita->isi_berita, 50) }}</p>
                                </div>
                                <a href="{{ route('berita.show', $berita->id) }}" class="text-yellow-500 text-sm font-semibold mt-4 hover:underline">Baca selengkapnya …</a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="col-span-full text-center text-gray-600">Tidak ada berita tersedia.</p>
                @endif
            </div>
        </div>
    </section>

    <!-- Galeri -->
    <section class="bg-white py-5">
        <div class="max-w-7xl mx-auto px-6 sm:px-20 md:px-16 text-center">
            <h1 class="font-extrabold text-3xl mb-4 py-5">Galeri Kami</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @if (isset($galeris) && $galeris->isNotEmpty())
                    @foreach ($galeris as $galeri)
                        <div class="relative">
                            <img src="{{ $galeri->image ? asset('storage/' . $galeri->image) : asset('asset/default.jpg') }}" alt="{{ $galeri->judul ?? 'Galeri' }}"
                                class="rounded-xl shadow-md object-cover w-full h-96">
                        </div>
                    @endforeach
                @else
                    <p class="col-span-full text-center text-gray-600">Tidak ada galeri tersedia.</p>
                @endif
            </div>
            <a href="{{ route('galeri') }}">
                <button class="bg-black text-white text-sm font-extrabold uppercase px-20 py-4 hover:bg-gray-800 transition duration-200 mt-6" type="button">
                    GALERI KAMI
                </button>
            </a>
        </div>
    </section>
@endsection