@extends('layouts.sidebar-layout')

@section('styles')
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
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
        [x-cloak] { display: none; }
        /* Modal Backdrop */
        dialog::backdrop {
            background: rgba(0, 0, 0, 0.5);
        }
    </style>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#pesanTable').DataTable({
                pageLength: 10,
                ordering: false,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                responsive: true,
                language: {
                    lengthMenu: "Tampilkan _MENU_ entri",
                    zeroRecords: "Tidak ada data yang ditemukan",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    infoEmpty: "Tidak ada entri yang tersedia",
                    infoFiltered: "(disaring dari _MAX_ total entri)",
                    search: "Cari:",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                }
            });
        });
    </script>
@endsection

@section('content')
<div x-data="{ openReplyForm: {} }">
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
            Dashboard Pesan Masuk
        </h1>

        <p class="mt-2 text-sm sm:text-base text-white/80">
            Kelola Pesan Masuk dengan mudah dan cepat.
        </p>
        </div>
    </div>

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 flex items-center shadow-sm mx-4 sm:mx-6 lg:mx-8">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 shadow-sm mx-4 sm:mx-6 lg:mx-8">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tabel Pesan -->
    <div class="px-4 sm:px-6 lg:px-8 mb-12">
        <div class="bg-white dark:bg-gray-600 rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Pesan Masuk</h2>
            </div>
            <div class="overflow-x-auto">
                <table id="pesanTable" class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Subjek</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Pesan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-600 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($pesans as $pesan)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">{{ $pesan->nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">{{ $pesan->email }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-300">{{ $pesan->subjek }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-300">
                                    {{ Str::limit($pesan->pesan, 100) }}
                                    @if (strlen($pesan->pesan) > 100)
                                        <button type="button" 
                                                class="text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300 text-sm"
                                                @click="$refs.modalPesan{{ $pesan->id }}.showModal()">
                                            Lihat Selengkapnya
                                        </button>
                                        <!-- Modal untuk Pesan Lengkap -->
                                        <dialog id="modalPesan{{ $pesan->id }}" 
                                                class="rounded-lg shadow-xl p-6 bg-white dark:bg-gray-600 max-w-2xl w-full">
                                            <div class="flex justify-between items-center mb-4">
                                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pesan Lengkap</h3>
                                                <button type="button" 
                                                        class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
                                                        onclick="this.closest('dialog').close()">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <p class="text-gray-700 dark:text-gray-300">{{ $pesan->pesan }}</p>
                                        </dialog>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $pesan->dibalas ? 'bg-green-100 text-green-600 dark:bg-green-600 dark:text-green-200' : 'bg-yellow-100 text-yellow-600 dark:bg-yellow-600 dark:text-yellow-200' }}">
                                        {{ $pesan->dibalas ? 'Dibalas' : 'Belum Dibalas' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if (!$pesan->dibalas)
                                        <button type="button" 
                                                class="text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300 flex items-center"
                                                @click="openReplyForm['{{ $pesan->id }}'] = !openReplyForm['{{ $pesan->id }}']">
                                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            Balas
                                        </button>
                                    @else
                                        <span class="text-gray-500 dark:text-gray-400 flex items-center">
                                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Sudah Dibalas
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @if (!$pesan->dibalas)
                                <tr x-show="openReplyForm['{{ $pesan->id }}']" x-cloak x-transition>
                                    <td colspan="6" class="px-6 py-4 bg-gray-50 dark:bg-gray-700">
                                        <form action="{{ route('dashboard.pesan.reply', $pesan) }}" method="POST" class="space-y-4">
                                            @csrf
                                            <div>
                                                <label for="balasan-{{ $pesan->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Balasan</label>
                                                <textarea name="balasan" 
                                                          id="balasan-{{ $pesan->id }}" 
                                                          class="mt-1 block w-full border-gray-300 dark:border-gray-500 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500 dark:bg-gray-600 dark:text-gray-300 @error('balasan') border-red-500 dark:border-red-500 @enderror" 
                                                          rows="4" 
                                                          required>{{ old('balasan') }}</textarea>
                                                @error('balasan')
                                                    <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="flex justify-end gap-4">
                                                <button type="button" 
                                                        class="bg-gray-300 dark:bg-gray-500 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 transition duration-200"
                                                        @click="openReplyForm['{{ $pesan->id }}'] = false">
                                                    Batal
                                                </button>
                                                <button type="submit" 
                                                        class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition duration-200 flex items-center">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                                    </svg>
                                                    Kirim Balasan
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Belum ada pesan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection