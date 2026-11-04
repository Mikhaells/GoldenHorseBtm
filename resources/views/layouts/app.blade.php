<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#111827">
    <title>@yield('title', 'Golden Horse Batam - Sekolah Berkuda Pertama di Batam')</title>
    <meta name="description" content="@yield('description', 'Golden Horse Batam adalah sekolah berkuda pertama di kawasan Batam yang menawarkan pengalaman berkuda bagi berbagai kalangan.')">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|playfair-display:400,500,600,700.css" rel="stylesheet" />
    <script>
        (function () {
            try {
                var s = localStorage.getItem('goldenhorse-theme');
                var d = (s === 'dark' || s === 'light')
                    ? s === 'dark'
                    : window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (d) document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-900 dark:bg-gray-900 dark:text-white">
    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />

    <x-whatsapp-button />
</body>
</html>
