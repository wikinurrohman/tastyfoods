<header class="relative w-full h-[250px] md:h-[450px]" x-data="{ open: false }">
    <img src="{{ asset('asset/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" alt="Monika Grab"
        class="w-full h-full object-cover" />
    <div class="absolute inset-0 bg-black bg-opacity-60 py-3 md:py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10">
            <!-- Navbar -->
            <div class="flex items-center justify-between w-full">
                <!-- Logo -->
                <div class="text-white text-xl md:text-2xl font-extrabold">
                    TASTY FOOD
                </div>

                <!-- Hamburger Button (Mobile Only) -->
                <button class="sm:hidden text-white focus:outline-none" @click="open = !open">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Desktop Nav -->
                <nav class="hidden sm:flex space-x-4 md:space-x-6 text-white text-xs md:text-sm tracking-wider">
                    <a class="hover:underline" href="/home">HOME</a>
                    <a class="hover:underline" href="/tentang">TENTANG</a>
                    <a class="hover:underline" href="/berita">BERITA</a>
                    <a class="hover:underline" href="/galeri">GALERI</a>
                    <a class="hover:underline" href="/kontak">KONTAK</a>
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
        </div>

        <!-- Judul Tengah -->
        <h2 class="absolute top-1/2 left-1/2 
            -translate-x-1/2 -translate-y-1/2
            text-center text-white font-extrabold
            text-2xl md:text-5xl tracking-tight">
            @yield('header-title', 'Default Title')
        </h2>

    </div>
</header>