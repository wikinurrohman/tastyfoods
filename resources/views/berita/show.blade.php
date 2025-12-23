<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - Tasty Food</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Open Sans', sans-serif; }
        h1,h2,h3 { font-family: 'Montserrat', sans-serif; }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #e5e7eb; }
        ::-webkit-scrollbar-thumb {
            background: #facc15;
            border-radius: 4px;
        }
        .dark ::-webkit-scrollbar-track { background: #1f2937; }
        .dark ::-webkit-scrollbar-thumb { background: #f59e0b; }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen">

<!-- ================= HERO HEADER ================= -->
<section class="relative h-[260px] sm:h-[320px] overflow-hidden">
    <img src="{{ asset('asset/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}"
         class="absolute inset-0 w-full h-full object-cover" alt="Header">

    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/30"></div>

    <div class="relative z-10 h-full flex items-center">
        <div class="container mx-auto px-4 max-w-5xl text-white">
            <span class="inline-flex items-center gap-2 mb-3 bg-yellow-500 text-black px-4 py-1 rounded-full text-sm font-semibold">
                <i class="fas fa-newspaper"></i> Detail Berita
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold leading-tight">
                {{ $berita->judul }}
            </h1>
            <p class="mt-3 text-sm opacity-90 flex items-center gap-2">
                <i class="fas fa-calendar-alt text-yellow-400"></i>
                {{ \Carbon\Carbon::parse($berita->tanggal)->format('d M Y') }}
            </p>
        </div>
    </div>
</section>

<!-- ================= CONTENT ================= -->
<main class="container mx-auto px-4 max-w-5xl py-12">

    <!-- DETAIL BERITA -->
    <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden mb-16">

        <img src="{{ asset('storage/' . $berita->image) }}"
             class="w-full h-60 sm:h-80 object-cover" alt="Gambar Berita">

        <div class="p-6 sm:p-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mb-4">
                {{ $berita->judul }}
            </h2>

            <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-6">
                <i class="fas fa-calendar-alt mr-2 text-yellow-500"></i>
                {{ \Carbon\Carbon::parse($berita->tanggal)->format('d M Y') }}
            </div>

            <div class="prose max-w-none text-gray-700 dark:text-gray-300 leading-relaxed">
                {!! nl2br(e($berita->isi_berita)) !!}
            </div>

            <div class="mt-10 flex flex-wrap gap-4">
                <a href="{{ route('berita') }}"
                   class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-2 rounded-lg font-semibold transition">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Berita
                </a>

                <button onclick="navigator.share ? navigator.share({ title: '{{ $berita->judul }}', url: window.location.href }) : alert('Browser tidak support share')"
                        class="inline-flex items-center gap-2 border border-yellow-500 text-yellow-600 hover:bg-yellow-500 hover:text-black px-6 py-2 rounded-lg font-semibold transition">
                    <i class="fas fa-share-alt"></i>
                    Bagikan
                </button>
            </div>
        </div>
    </article>

    <!-- ================= BERITA LAINNYA ================= -->
    @isset($beritaLainnya)
    <section>
        <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 flex items-center gap-2">
            <i class="fas fa-layer-group text-yellow-500"></i>
            Berita Lainnya
        </h3>

        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($beritaLainnya as $item)
                <a href="{{ route('berita.show', $item->id) }}"
                   class="group bg-white dark:bg-gray-800 rounded-xl shadow hover:shadow-2xl transition overflow-hidden">

                    <img src="{{ asset('storage/' . $item->image) }}"
                         class="h-40 w-full object-cover group-hover:scale-105 transition">

                    <div class="p-4">
                        <h4 class="font-semibold text-gray-800 dark:text-white line-clamp-2">
                            {{ $item->judul }}
                        </h4>
                        <p class="text-sm text-gray-500 mt-2 flex items-center gap-1">
                            <i class="fas fa-calendar-alt text-yellow-500"></i>
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endisset

</main>

<!-- ================= FOOTER ================= -->
<footer class="bg-gray-200 dark:bg-gray-800 py-4 text-center text-sm text-gray-600 dark:text-gray-400">
    © {{ date('Y') }} Tasty Food. All rights reserved.
</footer>

</body>
</html>
