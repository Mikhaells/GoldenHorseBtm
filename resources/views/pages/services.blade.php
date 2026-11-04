@php use App\Models\Setting; @endphp

@extends('layouts.app')

@section('title', 'Layanan - ' . Setting::get('company_name', 'Golden Horse Batam'))

@section('content')
<section class="pt-32 pb-20 bg-gradient-to-br from-gray-900 via-gray-800 to-amber-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-white mb-4">{{ Setting::get('services_title', 'Layanan Kami') }}</h1>
            <p class="text-xl text-gray-300">{{ Setting::get('services_subtitle', 'Pilih paket yang sesuai dengan kebutuhan Anda') }}</p>
        </div>
    </div>
</section>

<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-{{ min($services->count(), 3) }} gap-8">
            @foreach($services as $index => $service)
                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition {{ $index === 0 ? 'border-2 border-amber-500' : '' }}">
                    <div class="h-48 bg-gradient-to-br from-amber-400 to-amber-600 overflow-hidden">
                        @if($service->image_path)
                            <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $service->name }}</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6">{{ $service->description }}</p>
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Harga:</p>
                            <div class="flex items-center justify-between">
                                <span class="text-3xl font-bold text-amber-600">{{ $service->price_formatted }}</span>
                            </div>
                        </div>
                        <a href="https://wa.me/{{ Setting::get('whatsapp', '6285364286984') }}?text=Halo%20saya%20ingin%20booking%20{{ urlencode($service->name) }}" target="_blank" class="block mt-6 bg-amber-500 text-white text-center py-3 rounded-full font-medium hover:bg-amber-600 transition">
                            Booking Sekarang
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">{{ Setting::get('services_facilities_title', 'Fasilitas Termasuk') }}</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">{{ Setting::get('services_facilities_subtitle', 'Semua layanan kami sudah termasuk:') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="flex items-center space-x-4 bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm">
                <div class="w-12 h-12 bg-amber-100 dark:bg-gray-700 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">👨‍🏫</span>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Instruktur</p>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Pendampingan profesional</p>
                </div>
            </div>

            <div class="flex items-center space-x-4 bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm">
                <div class="w-12 h-12 bg-amber-100 dark:bg-gray-700 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">⛑️</span>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Peralatan Safety</p>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Helm dan pelindung</p>
                </div>
            </div>

            <div class="flex items-center space-x-4 bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm">
                <div class="w-12 h-12 bg-amber-100 dark:bg-gray-700 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">📸</span>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Foto Dokumentasi</p>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Dokumentasi momen Anda</p>
                </div>
            </div>

            <div class="flex items-center space-x-4 bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm">
                <div class="w-12 h-12 bg-amber-100 dark:bg-gray-700 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">🐴</span>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 dark:text-white">Kuda Terawat</p>
                    <p class="text-sm text-gray-600 dark:text-gray-300">Kuda sehat dan jinak</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-amber-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Masih Punya Pertanyaan?</h2>
        <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">
            Hubungi kami langsung untuk informasi lebih lanjut
        </p>
        <a href="https://wa.me/{{ Setting::get('whatsapp', '6285364286984') }}" target="_blank" class="bg-white text-amber-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-amber-50 transition inline-block">
            💬 Chat WhatsApp Kami
        </a>
    </div>
</section>
@endsection
