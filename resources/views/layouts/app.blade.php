<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Tasty Food</title>

    <!-- CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#16a34a">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />

    <!-- Tailwind & Alpine -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f7f8f5] text-black font-sans">

    <!-- HEADER -->
    @if (in_array(request()->path(), ['/', 'home']))
        @include('layouts.partials.header-home')
    @else
        @include('layouts.partials.header')
    @endif

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')

<!-- CHAT BUTTON -->
    <div id="chatbot-btn">💬</div>

    <!-- CHAT POPUP -->
    <div id="chatbot-popup">
        <div class="chat-header">
            <div class="chat-title">
                <strong>Tasty Food Ai</strong><br>
            </div>
            <div id="chatbot-close" class="chat-close">✕</div>
        </div>

        <div class="chat-body" id="chatbox">
            <div class="bubble bot">
                Halo 👋<br>Ada yang bisa kami bantu?
            </div>
        </div>

        <div class="chat-footer">
            <input id="chat-input" placeholder="Tulis pesan..." />
            <button id="chat-send">➤</button>
        </div>
    </div>
    </main>

    <!-- FOOTER -->
    @include('layouts.partials.footer')

    <!-- PAGE SCRIPTS -->
    @yield('scripts')

    <!-- PWA SERVICE WORKER -->
    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js')
                .then(function (registration) {
                    console.log('Service Worker registered:', registration.scope);
                })
                .catch(function (error) {
                    console.log('Service Worker registration failed:', error);
                });
        });
    }
    </script>

</body>
</html>