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
    <meta name="theme-color" content="#111827">
    <title>Admin - @yield('title', 'Golden Horse Batam')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
@php
    $companyName = \App\Models\Setting::get('company_name', 'Golden Horse');
    $logoPath = \App\Models\Setting::get('logo_path');
@endphp
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-gray-900 text-white flex flex-col">
            <div class="p-6 border-b border-gray-800">
                @if($logoPath)
                    <img src="{{ asset('storage/' . $logoPath) }}" alt="{{ $companyName }}" class="h-12 w-auto object-contain mb-2">
                @else
                    <h1 class="text-xl font-bold text-amber-400">🐴 Golden Horse</h1>
                @endif
                <p class="text-sm text-gray-400">Admin Panel</p>
            </div>

            <nav class="flex-1 p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.settings.general') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.settings.general') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>🏷️</span>
                    <span>Logo & Info</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>⚙️</span>
                    <span>Pengaturan</span>
                </a>
                <a href="{{ route('admin.services.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.services.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>🐴</span>
                    <span>Layanan</span>
                </a>
                <a href="{{ route('admin.galleries.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.galleries.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>🖼️</span>
                    <span>Galeri</span>
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.testimonials.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>💬</span>
                    <span>Testimoni</span>
                </a>
                <a href="{{ route('admin.features.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.features.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>🏆</span>
                    <span>Keunggulan</span>
                </a>
                <a href="{{ route('admin.facilities.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.facilities.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>🏟️</span>
                    <span>Fasilitas</span>
                </a>
                <a href="{{ route('admin.tips.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.tips.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>💡</span>
                    <span>Tips</span>
                </a>
                <a href="{{ route('admin.hero-sections.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.hero-sections.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>🎯</span>
                    <span>Hero Section</span>
                </a>
                <a href="{{ route('admin.cta-sections.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.cta-sections.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>📢</span>
                    <span>CTA Sections</span>
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.contacts.*') ? 'bg-amber-600' : 'hover:bg-gray-800' }} transition">
                    <span>📬</span>
                    <span>Pesan</span>
                </a>
            </nav>

            <div class="p-4 border-t border-gray-800">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center space-x-3 px-4 py-2 text-gray-400 hover:text-white transition mb-2">
                    <span>🌐</span>
                    <span>Lihat Website</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center space-x-3 px-4 py-2 text-gray-400 hover:text-red-400 transition w-full">
                        <span>🚪</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
