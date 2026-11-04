@php use App\Models\Setting; @endphp

@extends('layouts.app')

@section('title', Setting::get('company_name', 'Golden Horse Batam') . ' - ' . Setting::get('company_tagline', 'Sekolah Berkuda Pertama di Batam'))

@section('content')
<section class="relative min-h-screen flex items-center bg-gradient-to-br from-gray-900 via-gray-800 to-amber-900">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="absolute inset-0">
        <img src="{{ $hero->image_url ?? 'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?w=1920' }}" alt="{{ $hero->title ?? 'Horse' }}" class="w-full h-full object-cover opacity-40">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="max-w-3xl">
            @if($hero?->badge)
                <span class="inline-block bg-amber-500/20 text-amber-400 px-4 py-2 rounded-full text-sm font-medium mb-6">
                    {{ $hero->badge }}
                </span>
            @endif
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                {!! $hero->title ?? 'Rasakan Pengalaman <span class="text-amber-400">Berkuda</span> yang Tak Terlupakan' !!}
            </h1>
            <p class="text-xl text-gray-300 mb-8">
                {{ $hero->description ?? '' }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                @if($hero?->primary_button_url)
                    <a href="{{ $hero->primary_button_url }}" target="_blank" class="bg-amber-500 text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-amber-600 transition text-center">
                        {{ $hero->primary_button_text ?? 'Booking Sekarang' }}
                    </a>
                @endif
                @if($hero?->secondary_button_url)
                    <a href="{{ $hero->secondary_button_url }}" class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-gray-900 transition text-center">
                        {{ $hero->secondary_button_text ?? 'Lihat Layanan' }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

@if($services->count() > 0)
<section class="py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">{{ Setting::get('home_services_title', 'Layanan Kami') }}</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">{{ Setting::get('home_services_subtitle', 'Pilih paket yang sesuai dengan kebutuhan Anda') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-{{ min($services->count(), 3) }} gap-8">
            @foreach($services as $service)
                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg p-8 hover:shadow-xl transition flex flex-col">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ $service->name }}</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-6 flex-1">{{ $service->description }}</p>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                        <span class="text-2xl font-bold text-amber-600">{{ $service->price_formatted }}</span>
                        <a href="https://wa.me/{{ Setting::get('whatsapp', '6285364286984') }}" target="_blank" class="bg-amber-500 text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-amber-600 transition">
                            Booking
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('services') }}" class="inline-block bg-gray-900 text-white px-8 py-3 rounded-full font-medium hover:bg-gray-800 transition">
                Lihat Semua Layanan →
            </a>
        </div>
    </div>
</section>
@endif

@if($galleries->count() > 0)
<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">{{ Setting::get('home_gallery_title', 'Galeri Kami') }}</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">{{ Setting::get('home_gallery_subtitle', 'Momen-momen indah bersama Golden Horse') }}</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($galleries as $gallery)
                <div class="aspect-square rounded-2xl overflow-hidden bg-gray-200 dark:bg-gray-700">
                    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover hover:scale-110 transition duration-500">
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('gallery') }}" class="inline-block bg-gray-900 text-white px-8 py-3 rounded-full font-medium hover:bg-gray-800 transition">
                Lihat Galeri Lengkap →
            </a>
        </div>
    </div>
</section>
@endif

@if($testimonials->count() > 0)
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-white mb-4">{{ Setting::get('home_testimonial_title', 'Apa Kata Mereka?') }}</h2>
            <p class="text-xl text-gray-400">{{ Setting::get('home_testimonial_subtitle', 'Testimoni dari pengunjung yang puas') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-{{ min($testimonials->count(), 3) }} gap-8">
            @foreach($testimonials->take(3) as $testimonial)
                <div class="bg-gray-800 rounded-2xl p-8">
                    <div class="flex items-center mb-4">
                        <div class="flex text-amber-400">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                                ★
                            @endfor
                        </div>
                    </div>
                    <p class="text-gray-300 mb-6">"{{ $testimonial->content }}"</p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr($testimonial->visitor_name, 0, 1) }}
                        </div>
                        <div class="ml-3">
                            <p class="text-white font-medium">{{ $testimonial->visitor_name }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="py-20 bg-amber-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Siap Merasakan Pengalaman Berkuda?</h2>
        <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">
            Hubungi kami sekarang untuk reservasi atau informasi lebih lanjut
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="https://wa.me/{{ Setting::get('whatsapp', '6285364286984') }}" target="_blank" class="bg-white text-amber-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-amber-50 transition">
                💬 Chat WhatsApp
            </a>
            <a href="{{ route('contact') }}" class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-white hover:text-amber-600 transition">
                📝 Formulir Kontak
            </a>
        </div>
    </div>
</section>
@endsection
