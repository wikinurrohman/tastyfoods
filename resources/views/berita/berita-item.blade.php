<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <img alt="{{ $berita->judul }}" class="w-full h-48 object-cover"
        src="{{ $berita->image ? asset('storage/' . $berita->image) : asset('asset/placeholder.jpg') }}" />
    <div class="p-4">
        <h4 class="font-bold text-base sm:text-lg mb-2">{{ Str::limit($berita->judul, 50) }}</h4>
        <p class="text-sm text-gray-600 mb-3">{{ Str::limit($berita->isi_berita, 100) }}</p>
        <a href="{{ route('berita.show', $berita->id) }}"
            class="text-yellow-500 font-semibold hover:underline">Baca Selengkapnya</a>
    </div>
</div>