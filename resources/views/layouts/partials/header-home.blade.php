<header class="bg-[#f5f5f5] relative overflow-hidden" x-data="{ open: false }">
        <div class="relative max-w-7xl mx-auto flex items-center justify-between px-6 py-3 md:px-16 md:py-6 z-10">
            <div class="flex items-center justify-between w-full sm:w-auto">
                <!-- Logo -->
                <div class="text-black text-xl md:text-2xl font-extrabold">
                    TASTY FOOD
                </div>

                <!-- Hamburger Button (Mobile Only) -->
                <button class="sm:hidden text-black focus:outline-none" @click="open = !open">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex space-x-4 md:space-x-6 text-xs md:text-sm tracking-wider text-black"
                style="transform: translateX(-500px);">
                <a class="hover:underline" href="/home"> HOME </a>
                <a class="hover:underline" href="/tentang"> TENTANG </a>
                <a class="hover:underline" href="/berita"> BERITA </a>
                <a class="hover:underline" href="/galeri"> GALERI </a>
                <a class="hover:underline" href="/kontak"> KONTAK </a>
            </nav>
        </div>

        <!-- Mobile Nav Dropdown -->
        <div class="sm:hidden absolute left-0 right-0 top-12 bg-white text-black shadow-lg z-10" x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-x-full"
            x-transition:enter-end="opacity-100 transform translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-x-0"
            x-transition:leave-end="opacity-0 transform translate-x-full">
            <div class="flex flex-col items-center py-4 space-y-2 text-xs font-medium">
                <a class="block hover:underline px-4 py-1" href="/home">HOME</a>
                <a class="block hover:underline px-4 py-1" href="/tentang">TENTANG</a>
                <a class="block hover:underline px-4 py-1" href="/berita">BERITA</a>
                <a class="block hover:underline px-4 py-1" href="/galeri">GALERI</a>
                <a class="block hover:underline px-4 py-1" href="/kontak">KONTAK</a>
            </div>
        </div>

        <div class="absolute hidden md:block"
            style="top: -300px; right: -300px; width: 1000px; height: 1000px; pointer-events: none; overflow: visible;">
            <img src="{{ asset('asset/img-4-2000x2000.png') }}" alt="Plate with food"
                class="w-full h-full object-contain transform origin-center" draggable="false" />
        </div>