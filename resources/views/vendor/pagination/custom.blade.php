@if ($paginator->hasPages())
    <nav class="flex justify-between items-center w-full">
        <!-- Previous Button -->
        <div>
            @if ($paginator->onFirstPage())
                <span class="px-4 py-2 text-gray-400 cursor-not-allowed text-sm font-semibold">
                    <i class="fas fa-chevron-left mr-2"></i>Berita Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition-colors duration-300 text-sm font-semibold flex items-center">
                    <i class="fas fa-chevron-left mr-2"></i>Berita Sebelumnya
                </a>
            @endif
        </div>

        <!-- Next Button -->
        <div>
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition-colors duration-300 text-sm font-semibold flex items-center">
                    Berita Selanjutnya<i class="fas fa-chevron-right ml-2"></i>
                </a>
            @else
                <span class="px-4 py-2 text-gray-400 cursor-not-allowed text-sm font-semibold">
                    Berita Selanjutnya<i class="fas fa-chevron-right ml-2"></i>
                </span>
            @endif
        </div>
    </nav>
@endif