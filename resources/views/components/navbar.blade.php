@props(['transparent' => false])

@php
    $companyName = \App\Models\Setting::get('company_name', 'Golden Horse');
    $whatsapp = \App\Models\Setting::get('whatsapp', '6285364286984');
    $logoPath = \App\Models\Setting::get('logo_path');
@endphp

<nav id="site-nav" x-data="{ open: false }" class="nav-layer fixed w-full z-50 top-0 {{ $transparent ? 'bg-transparent' : 'bg-white shadow-sm dark:bg-gray-900 dark:shadow-black/30' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                @if($logoPath)
                    <img src="{{ asset('storage/' . $logoPath) }}" alt="{{ $companyName }}" class="h-12 w-auto object-contain">
                @else
                    <span class="text-2xl font-bold {{ $transparent ? 'text-white' : 'text-amber-600' }}">
                        🐴 {{ $companyName }}
                    </span>
                @endif
            </a>

            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="font-medium {{ $transparent ? 'text-white hover:text-amber-300' : 'text-gray-700 hover:text-amber-600 dark:text-gray-300' }} transition">Beranda</a>
                <a href="{{ route('about') }}" class="font-medium {{ $transparent ? 'text-white hover:text-amber-300' : 'text-gray-700 hover:text-amber-600 dark:text-gray-300' }} transition">Tentang</a>
                <a href="{{ route('services') }}" class="font-medium {{ $transparent ? 'text-white hover:text-amber-300' : 'text-gray-700 hover:text-amber-600 dark:text-gray-300' }} transition">Layanan</a>
                <a href="{{ route('gallery') }}" class="font-medium {{ $transparent ? 'text-white hover:text-amber-300' : 'text-gray-700 hover:text-amber-600 dark:text-gray-300' }} transition">Galeri</a>
                <a href="{{ route('contact') }}" class="font-medium {{ $transparent ? 'text-white hover:text-amber-300' : 'text-gray-700 hover:text-amber-600 dark:text-gray-300' }} transition">Kontak</a>
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="bg-amber-500 text-white px-6 py-2 rounded-full font-medium hover:bg-amber-600 transition">
                    Booking Sekarang
                </a>

                <button type="button" data-theme-toggle
                    class="{{ $transparent ? 'text-white' : 'text-gray-700 dark:text-gray-300' }} p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition"
                    aria-label="Ganti tema">
                    <svg data-theme-icon="dark" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <svg data-theme-icon="light" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </button>
            </div>

            <button @click="open = !open" class="md:hidden {{ $transparent ? 'text-white' : 'text-gray-700 dark:text-gray-300' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-transition class="md:hidden bg-white border-t dark:bg-gray-900 dark:border-gray-800">
        <div class="px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-amber-600 dark:text-gray-300">Beranda</a>
            <a href="{{ route('about') }}" class="block py-2 text-gray-700 hover:text-amber-600 dark:text-gray-300">Tentang</a>
            <a href="{{ route('services') }}" class="block py-2 text-gray-700 hover:text-amber-600 dark:text-gray-300">Layanan</a>
            <a href="{{ route('gallery') }}" class="block py-2 text-gray-700 hover:text-amber-600 dark:text-gray-300">Galeri</a>
            <a href="{{ route('contact') }}" class="block py-2 text-gray-700 hover:text-amber-600 dark:text-gray-300">Kontak</a>
            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="block bg-amber-500 text-white px-6 py-2 rounded-full font-medium text-center hover:bg-amber-600">
                Booking Sekarang
            </a>
            <button type="button" data-theme-toggle class="flex items-center gap-2 py-2 text-gray-700 dark:text-gray-300" aria-label="Ganti tema">
                <svg data-theme-icon="dark" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <svg data-theme-icon="light" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span class="text-sm font-medium">Ganti Tema</span>
            </button>
        </div>
    </div>
</nav>
