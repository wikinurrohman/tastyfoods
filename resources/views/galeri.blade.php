@extends('layouts.app')

@section('title', 'Galeri')

@section('header-title', 'GALERI KAMI')

@section('content')
    <!-- Carousel Section Start -->        
    <section class="bg-gray-100 py-16 px-4 w-full">
        <section class="my-10 w-full max-w-7xl mx-auto px-4">
            <div class="relative w-full h-[300px] sm:h-[400px] md:h-[500px] lg:h-[600px] overflow-hidden rounded-2xl shadow-2xl">
                <img id="carouselImage" 
                    src="{{ $galeris->isNotEmpty() ? asset('storage/' . $galeris->first()->image) : asset('asset/placeholder.jpg') }}"
                    alt="Carousel Image" 
                    class="w-full h-full object-cover transition-all duration-500 ease-in-out opacity-100 translate-x-0" />

                <button id="prevButton"
                        class="absolute top-1/2 left-0 transform -translate-y-1/2 z-10 bg-white bg-opacity-80 text-black 
                            px-2 sm:px-3 md:px-4 py-2 rounded-r-full hover:bg-opacity-100 shadow-lg">
                    <img src="{{ asset('asset/lefticon.png') }}" alt="Previous"
                        class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 object-contain" />
                </button>

                <button id="nextButton"
                        class="absolute top-1/2 right-0 transform -translate-y-1/2 z-10 bg-white bg-opacity-80 text-black 
                            px-2 sm:px-3 md:px-4 py-2 rounded-l-full hover:bg-opacity-100 shadow-lg">
                    <img src="{{ asset('asset/righticon.png') }}" alt="Next"
                        class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 object-contain" />
                </button>
            </div>
        </section>
    </section>
    <!-- Carousel Section End -->

    <!-- Gallery Grid -->
    <section class="bg-white py-16 px-4 w-full">
        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach ($galeris as $galeri)
                <img alt="{{ $galeri->judul }}"
                    class="rounded-lg shadow-lg object-cover w-full aspect-square" 
                    src="{{ asset('storage/' . $galeri->image) }}" />
            @endforeach
        </section>
    </section>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const images = @json($galeris->pluck('image'));
            let currentIndex = 0;
            let isAnimating = false;

            const carouselImage = document.getElementById('carouselImage');
            const prevButton = document.getElementById('prevButton');
            const nextButton = document.getElementById('nextButton');

            function updateImage(direction = 'next') {
                if (isAnimating) return;
                isAnimating = true;

                carouselImage.classList.remove('opacity-100', 'translate-x-0');
                carouselImage.classList.add(
                    direction === 'next' ? 'opacity-0' : 'opacity-0',
                    direction === 'next' ? '-translate-x-12' : 'translate-x-12'
                );

                setTimeout(() => {
                    currentIndex = direction === 'next'
                        ? (currentIndex + 1) % images.length
                        : (currentIndex - 1 + images.length) % images.length;

                    carouselImage.src = `/storage/${images[currentIndex]}`;

                    carouselImage.classList.remove('opacity-0', '-translate-x-12', 'translate-x-12');
                    carouselImage.classList.add(
                        direction === 'next' ? 'opacity-0' : 'opacity-0',
                        direction === 'next' ? 'translate-x-12' : '-translate-x-12'
                    );

                    setTimeout(() => {
                        carouselImage.classList.remove('opacity-0', 'translate-x-12', '-translate-x-12');
                        carouselImage.classList.add('opacity-100', 'translate-x-0');
                        isAnimating = false;
                    }, 50);
                }, 500);
            }

            prevButton.addEventListener('click', () => updateImage('prev'));
            nextButton.addEventListener('click', () => updateImage('next'));
        });
    </script>
@endsection