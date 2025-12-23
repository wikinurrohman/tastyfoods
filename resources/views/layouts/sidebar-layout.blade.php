<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        /* ================================
        Custom Scrollbar (KUNING)
        ================================= */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #e5e7eb; /* gray-200 */
        }

        ::-webkit-scrollbar-thumb {
            background: #facc15; /* yellow-400 */
            border-radius: 4px;
        }

        /* Dark Mode Scrollbar */
        .dark ::-webkit-scrollbar-track {
            background: #1f2937; /* gray-800 */
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #f59e0b; /* yellow-500 */
        }

        /* ================================
        Sidebar Icons
        ================================= */
        .sidebar-icon {
            filter: brightness(0.4);
            transition: all 0.3s ease;
        }

        .dark .sidebar-icon {
            filter: brightness(0.8) invert(1);
        }

        .sidebar-item:hover .sidebar-icon,
        .sidebar-item.active .sidebar-icon {
            filter: brightness(0); /* icon jadi hitam */
        }

        /* ================================
        Sidebar Active State (KUNING)
        ================================= */
        .sidebar-item.active {
            position: relative;
            background-color: #facc15; /* yellow-400 */
            color: #000000;
        }

        .sidebar-item.active span {
            color: #000000;
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900 font-sans">

    <div x-data="{ open: true }" x-init="open = window.innerWidth >= 768" class="flex h-screen">

        <!-- Sidebar -->
        <div :class="open ? 'w-64' : 'w-20'" class="bg-white dark:bg-gray-800 shadow-lg transition-all duration-300 flex flex-col">
            <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                <template x-if="open">
                    <span class="text-gray-900 dark:text-white text-xl md:text-2xl font-extrabold">TASTY FOOD</span>
                </template>
                <button @click="open = !open" 
                        :class="open ? 'ml-auto' : 'mx-auto'" 
                        class="text-gray-400 dark:text-gray-300 hover:text-gray-700 dark:hover:text-gray-200 focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <nav class="flex flex-col space-y-2 p-4 flex-grow text-sm font-medium">
                <a href="{{ route('dashboard.pesan.index') }}" 
                    class="sidebar-item flex items-center space-x-2 p-2 rounded-md transition-all duration-200 {{ request()->routeIs('dashboard.pesan.index') ? 'active bg-yellow-500 text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-yellow-400 dark:hover:bg-gray-700' }}">
                    <img src="{{ asset('asset/dashboard.png') }}" alt="Dashboard Icon" 
                        class="w-5 h-5 sidebar-icon transition-all duration-200 opacity-80 dark:opacity-90" :class="!open ? 'mx-auto' : ''">
                    <span x-show="open" class="truncate">Dashboard</span>
                </a>

                <a href="{{ route('tentang.index') }}" 
                    class="sidebar-item flex items-center space-x-2 p-2 rounded-md transition-all duration-200 {{ request()->routeIs('tentang.index') ? 'active bg-yellow-500 text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-yellow-400 dark:hover:bg-gray-700' }}">
                    <img src="{{ asset('asset/tentang.png') }}" alt="Tentang Icon" 
                        class="w-5 h-5 sidebar-icon transition-all duration-200 opacity-80 dark:opacity-90" :class="!open ? 'mx-auto' : ''">
                    <span x-show="open" class="truncate">Tentang</span>
                </a>

                <a href="{{ route('berita.index') }}" 
                    class="sidebar-item flex items-center space-x-2 p-2 rounded-md transition-all duration-200 {{ request()->routeIs('berita.index') ? 'active bg-yellow-500 text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-yellow-400 dark:hover:bg-gray-700' }}">
                    <img src="{{ asset('asset/berita.png') }}" alt="Berita Icon" 
                        class="w-5 h-5 sidebar-icon transition-all duration-200 opacity-80 dark:opacity-90" :class="!open ? 'mx-auto' : ''">
                    <span x-show="open" class="truncate">Berita</span>
                </a>

                <a href="{{ route('galeri.index') }}" 
                    class="sidebar-item flex items-center space-x-2 p-2 rounded-md transition-all duration-200 {{ request()->routeIs('galeri.index') ? 'active bg-yellow-500 text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-yellow-400 dark:hover:bg-gray-700' }}">
                    <img src="{{ asset('asset/galeri.png') }}" alt="Galeri Icon" 
                        class="w-5 h-5 sidebar-icon transition-all duration-200 opacity-80 dark:opacity-90" :class="!open ? 'mx-auto' : ''">
                    <span x-show="open" class="truncate">Galeri</span>
                </a>

                <a href="{{ route('kontak.index') }}" 
                    class="sidebar-item flex items-center space-x-2 p-2 rounded-md transition-all duration-200 {{ request()->routeIs('kontak.index') ? 'active bg-yellow-500 text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-yellow-400 dark:hover:bg-gray-700' }}">
                    <img src="{{ asset('asset/kontak.png') }}" alt="Kontak Icon" 
                        class="w-5 h-5 sidebar-icon transition-all duration-200 opacity-80 dark:opacity-90" :class="!open ? 'mx-auto' : ''">
                    <span x-show="open" class="truncate">Kontak</span>
                </a>

                <a href="{{ route('profile.edit') }}" 
                    class="sidebar-item flex items-center space-x-2 p-2 rounded-md transition-all duration-200 {{ request()->routeIs('profile.edit') ? 'active bg-yellow-500 text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-yellow-400 dark:hover:bg-gray-700' }}">
                    <img src="{{ asset('asset/edit.png') }}" alt="Edit Profile Icon" 
                        class="w-5 h-5 sidebar-icon transition-all duration-200 opacity-80 dark:opacity-90" :class="!open ? 'mx-auto' : ''">
                    <span x-show="open" class="truncate">Edit Profil</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="sidebar-item flex items-center w-full p-2 rounded-md transition-all duration-200 text-red-500 hover:bg-red-100"
                            :class="open ? 'space-x-2' : 'justify-center'">
                        <img src="{{ asset('asset/logout.png') }}" alt="Logout Icon" 
                            class="w-5 h-5 sidebar-icon transition-all duration-200 opacity-80 dark:opacity-90" :class="!open ? 'mx-auto' : ''">
                        <span x-show="open" class="truncate">Logout</span>
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-6 overflow-auto bg-gray-100 dark:bg-gray-900">
            @yield('content')
        </main>
    </div>

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>