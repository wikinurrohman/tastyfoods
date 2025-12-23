<!-- Sidebar Navigation Template -->
<div class="flex h-screen bg-gray-100 dark:bg-gray-900">
    <!-- Sidebar -->
    <div x-data="{ open: true }" :class="open ? 'w-64' : 'w-20'" class="transition-all duration-300 bg-white dark:bg-gray-800 shadow-md">
        <!-- Logo & Toggle -->
        <div class="flex items-center justify-between p-4">
            <div class="flex items-center space-x-2">
                <span class="text-black text-xl md:text-2xl font-extrabold">TASTY FOOD</span>
            </div>
            <button @click="open = !open" class="text-gray-500 dark:text-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Menu -->
        <nav class="flex flex-col space-y-2 p-4 text-sm">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 p-2 rounded-md hover:bg-yellow-500">
                <img src="{{ asset('asset/dashboard.png') }}" alt="Dashboard Icon" class="w-5 h-5">
                <span x-show="open">Dashboard</span>
            </a>
            <a href="#" class="flex items-center space-x-2 p-2 rounded-md hover:bg-yellow-500">
                <img src="{{ asset('asset/home.png') }}" alt="Home Icon" class="w-5 h-5">
                <span x-show="open">Home</span>
            </a>
            <a href="#" class="flex items-center space-x-2 p-2 rounded-md hover:bg-yellow-500">
                <img src="{{ asset('asset/tentang.png') }}" alt="Tentang Icon" class="w-5 h-5">
                <span x-show="open">Tentang</span>
            </a>
            <a href="#" class="flex items-center space-x-2 p-2 rounded-md hover:bg-yellow-500">
                <img src="{{ asset('asset/berita.png') }}" alt="Berita Icon" class="w-5 h-5">
                <span x-show="open">Berita</span>
            </a>
            <a href="#" class="flex items-center space-x-2 p-2 rounded-md hover:bg-yellow-500">
                <img src="{{ asset('asset/galeri.png') }}" alt="Galeri Icon" class="w-5 h-5">
                <span x-show="open">Likes</span>
            </a>
            <a href="#" class="flex items-center space-x-2 p-2 rounded-md hover:bg-yellow-500">
                <img src="{{ asset('asset/kontak.png') }}" alt="Kontak Icon" class="w-5 h-5">
                <span x-show="open">Kontak</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2 p-2 rounded-md {{ request()->routeIs('profile.edit') ? 'bg-yellow-500 text-white' : 'hover:bg-yellow-500' }}">
                <img src="{{ asset('asset/edit.png') }}" alt="Edit Profile Icon" class="w-5 h-5">
                <span x-show="open">Edit Profile</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center space-x-2 p-2 rounded-md hover:bg-red-100 dark:hover:bg-gray-700 text-red-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7" />
                    </svg>
                    <span x-show="open">Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-6 overflow-y-auto">
        @yield('content')
    </div>
</div>

<!-- Add Alpine.js -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
