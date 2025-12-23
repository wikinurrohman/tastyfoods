@extends('layouts.sidebar-layout')

@section('styles')
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <style>
        #contentModal {
            z-index: 9999 !important;
        }
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 1rem;
        }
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
    </style>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#kontenTable1, #kontenTable2, #kontenTable3').each(function() {
                $(this).DataTable({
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

            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true,
                'disableScrolling': true
            });

            $('body').on('click', '.see-more', function(e) {
                e.preventDefault();
                const content = $(this).data('content');
                openModal('Konten Lengkap', content);
            });

            function openModal(title, content) {
                const modal = $('#contentModal');
                const modalTitle = $('#modalTitle');
                const modalContent = $('#modalContent');

                modalTitle.text(title);
                modalContent.html(`<p class="text-gray-600 dark:text-gray-300">${content}</p>`);
                modal.removeClass('hidden');
            }

            $('#closeModal').on('click', function() {
                $('#contentModal').addClass('hidden');
            });

            $('#contentModal').on('click', function(e) {
                if (e.target === this) {
                    $(this).addClass('hidden');
                }
            });
        });
    </script>
@endsection

@section('content')
    <!-- Modal -->
    <div id="contentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white dark:bg-gray-600 rounded-lg shadow-xl w-full max-w-2xl p-6 transform transition-all duration-300">
            <div class="flex justify-between items-center mb-4">
                <h2 id="modalTitle" class="text-xl font-semibold text-gray-900 dark:text-white"></h2>
                <button id="closeModal" class="text-gray-500 hover:text-gray-600 dark:text-gray-400 dark:hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div id="modalContent" class="text-gray-600 dark:text-gray-300"></div>
        </div>
    </div>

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
            Dashboard Konten Tentang, Visi, dan Misi
        </h1>

        <p class="mt-2 text-sm sm:text-base text-white/80">
            Kelola konten Tentang, Visi, dan Misi dengan mudah dan cepat.
        </p>
        </div>
    </div>

    <!-- Section: Tentang -->
    <div class="px-4 sm:px-6 lg:px-8 mb-12">
        <div class="bg-white dark:bg-gray-600 rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Konten Tentang</h2>
                <a href="{{ route('tentang.create') }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Edit Tentang
                </a>
            </div>
            @if (session('success'))
                <div class="bg-green-100 text-green-600 p-4 rounded mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            <div class="overflow-x-auto">
                <table id="kontenTable1" class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                    <thead class="bg-gray-50 dark:bg-gray-600">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Text Bold</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Text</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Image 1</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Image 2</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-600 divide-y divide-gray-200 dark:divide-gray-600">
                        @foreach ($tentangs as $tentang)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-600 transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($tentang->tanggal)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    {{ $tentang->judul }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-300">
                                    {{ Str::limit($tentang->text_bold, 50) }}
                                    @if (strlen($tentang->text_bold) > 50)
                                        <a href="#" class="see-more text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300" data-content="{{ $tentang->text_bold }}">Lihat Semua</a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-300">
                                    {{ Str::limit($tentang->text, 50) }}
                                    @if (strlen($tentang->text) > 50)
                                        <a href="#" class="see-more text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300" data-content="{{ $tentang->text }}">Lihat Semua</a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    <a href="{{ $tentang->image1 ? Storage::url($tentang->image1) : asset('asset/placeholder.jpg') }}" 
                                        data-lightbox="tentang" 
                                        data-title="{{ $tentang->judul }} - Image 1">
                                        <img src="{{ $tentang->image1 ? Storage::url($tentang->image1) : asset('asset/placeholder.jpg') }}" 
                                            alt="Image 1 {{ $tentang->judul }}" 
                                            class="w-16 h-16 object-cover rounded-md shadow-sm hover:scale-105 transition duration-200">
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    <a href="{{ $tentang->image2 ? Storage::url($tentang->image2) : asset('asset/placeholder.jpg') }}" 
                                        data-lightbox="tentang" 
                                        data-title="{{ $tentang->judul }} - Image 2">
                                        <img src="{{ $tentang->image2 ? Storage::url($tentang->image2) : asset('asset/placeholder.jpg') }}" 
                                            alt="Image 2 {{ $tentang->judul }}" 
                                            class="w-16 h-16 object-cover rounded-md shadow-sm hover:scale-105 transition duration-200">
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-2">
                                    <a href="{{ route('tentang.edit', $tentang->id) }}" class="text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('tentang.destroy', $tentang->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 dark:text-red-400 dark:hover:text-red-300" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Section: Visi -->
    <div class="px-4 sm:px-6 lg:px-8 mb-12">
        <div class="bg-white dark:bg-gray-600 rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Konten Visi</h2>
                <a href="{{ route('visi.create') }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Visi
                </a>
            </div>
            @if (session('success'))
                <div class="bg-green-100 text-green-600 p-4 rounded mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            <div class="overflow-x-auto">
                <table id="kontenTable2" class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                    <thead class="bg-gray-50 dark:bg-gray-600">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Image 1</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Image 2</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Text</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-600 divide-y divide-gray-200 dark:divide-gray-600">
                        @foreach ($visis as $visi)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-600 transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($visi->tanggal)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    <a href="{{ $visi->image1 ? Storage::url($visi->image1) : 'https://via.placeholder.com/50' }}" 
                                       data-lightbox="visi" 
                                       data-title="Visi - Image 1">
                                        <img src="{{ $visi->image1 ? Storage::url($visi->image1) : 'https://via.placeholder.com/50' }}" 
                                             alt="Image 1" 
                                             class="w-16 h-16 object-cover rounded-md shadow-sm hover:scale-105 transition duration-200">
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    <a href="{{ $visi->image2 ? Storage::url($visi->image2) : 'https://via.placeholder.com/50' }}" 
                                       data-lightbox="visi" 
                                       data-title="Visi - Image 2">
                                        <img src="{{ $visi->image2 ? Storage::url($visi->image2) : 'https://via.placeholder.com/50' }}" 
                                             alt="Image 2" 
                                             class="w-16 h-16 object-cover rounded-md shadow-sm hover:scale-105 transition duration-200">
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-300">
                                    {{ Str::limit($visi->text, 50) }}
                                    @if (strlen($visi->text) > 50)
                                        <a href="#" class="see-more text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300" data-content="{{ $visi->text }}">Lihat Semua</a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-2">
                                    <a href="{{ route('visi.edit', $visi->id) }}" class="text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('visi.destroy', $visi->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 dark:text-red-400 dark:hover:text-red-300" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Section: Misi -->
    <div class="px-4 sm:px-6 lg:px-8 mb-12">
        <div class="bg-white dark:bg-gray-600 rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Konten Misi</h2>
                <a href="{{ route('misi.create') }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Misi
                </a>
            </div>
            @if (session('success'))
                <div class="bg-green-100 text-green-600 p-4 rounded mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            <div class="overflow-x-auto">
                <table id="kontenTable3" class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                    <thead class="bg-gray-50 dark:bg-gray-600">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Text</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-600 divide-y divide-gray-200 dark:divide-gray-600">
                        @foreach ($misis as $misi)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-600 transition duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($misi->tanggal)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-300">
                                    {{ Str::limit($misi->text, 50) }}
                                    @if (strlen($misi->text) > 50)
                                        <a href="#" class="see-more text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300" data-content="{{ $misi->text }}">Lihat Semua</a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                    <a href="{{ $misi->image ? Storage::url($misi->image) : 'https://via.placeholder.com/50' }}" 
                                       data-lightbox="misi" 
                                       data-title="Misi">
                                        <img src="{{ $misi->image ? Storage::url($misi->image) : 'https://via.placeholder.com/50' }}" 
                                             alt="Image" 
                                             class="w-16 h-16 object-cover rounded-md shadow-sm hover:scale-105 transition duration-200">
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex space-x-2">
                                    <a href="{{ route('misi.edit', $misi->id) }}" class="text-yellow-500 hover:text-yellow-600 dark:text-yellow-400 dark:hover:text-yellow-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('misi.destroy', $misi->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 dark:text-red-400 dark:hover:text-red-300" onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection