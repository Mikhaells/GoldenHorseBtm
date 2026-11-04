@php use App\Models\Setting; @endphp

@extends('layouts.app')

@section('title', 'Galeri - ' . Setting::get('company_name', 'Golden Horse Batam'))

@section('content')
<section class="pt-32 pb-20 bg-gradient-to-br from-gray-900 via-gray-800 to-amber-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-white mb-4">{{ Setting::get('gallery_title', 'Galeri Kami') }}</h1>
            <p class="text-xl text-gray-300">{{ Setting::get('gallery_subtitle', 'Momen-momen indah bersama Golden Horse') }}</p>
        </div>
    </div>
</section>

<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($galleries->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($galleries as $index => $gallery)
                    <div class="aspect-square rounded-2xl overflow-hidden bg-gray-200 dark:bg-gray-700 {{ $index === 0 ? 'col-span-2 row-span-2' : '' }}">
                        <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <p class="text-gray-500 dark:text-gray-400 text-lg">Belum ada foto di galeri</p>
            </div>
        @endif
    </div>
</section>

<section class="py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">{{ Setting::get('gallery_instagram_title', 'Follow Instagram Kami') }}</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">{{ Setting::get('gallery_instagram_subtitle', 'Dapatkan update foto dan video terbaru') }}</p>
        </div>

        <div class="text-center">
            <a href="{{ Setting::get('instagram', 'https://www.instagram.com/goldenhorsebtm/') }}" target="_blank" class="inline-flex items-center space-x-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white px-8 py-4 rounded-full font-semibold text-lg hover:from-purple-600 hover:to-pink-600 transition">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
                <span>{{ Setting::get('instagram_handle', '@goldenhorsebtm') }}</span>
            </a>
        </div>
    </div>
</section>

<section class="py-20 bg-amber-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Ingin Menciptakan Momen Sendiri?</h2>
        <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">
            Booking sekarang dan abadikan pengalaman berkuda Anda
        </p>
        <a href="https://wa.me/{{ Setting::get('whatsapp', '6285364286984') }}" target="_blank" class="bg-white text-amber-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-amber-50 transition inline-block">
            💬 Booking Sekarang
        </a>
    </div>
</section>
@endsection
