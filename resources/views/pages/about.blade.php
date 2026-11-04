@php use App\Models\Setting; @endphp

@extends('layouts.app')

@section('title', 'Tentang Kami - ' . Setting::get('company_name', 'Golden Horse Batam'))

@section('content')
<section class="pt-32 pb-20 bg-gradient-to-br from-gray-900 via-gray-800 to-amber-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-white mb-4">Tentang Kami</h1>
            <p class="text-xl text-gray-300">Mengenal {{ Setting::get('company_name', 'Golden Horse Batam') }} lebih dekat</p>
        </div>
    </div>
</section>

<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">{{ Setting::get('company_tagline', 'Sekolah Berkuda Pertama di Batam') }}</h2>
                <div class="text-lg text-gray-600 dark:text-gray-300 mb-6 space-y-4">
                    {!! nl2br(e(Setting::get('company_about', ''))) !!}
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="https://wa.me/{{ Setting::get('whatsapp', '6285364286984') }}" target="_blank" class="bg-amber-500 text-white px-8 py-3 rounded-full font-medium hover:bg-amber-600 transition text-center">
                        Hubungi Kami
                    </a>
                    <a href="{{ route('services') }}" class="border-2 border-gray-900 text-gray-900 dark:border-gray-300 dark:text-gray-100 px-8 py-3 rounded-full font-medium hover:bg-gray-900 hover:text-white dark:hover:bg-white dark:hover:text-gray-900 transition text-center">
                        Lihat Layanan
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-square rounded-2xl overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?w=800" alt="{{ Setting::get('company_name', 'Golden Horse Batam') }}" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-amber-500 text-white p-6 rounded-2xl shadow-xl">
                    <p class="text-3xl font-bold">{{ Setting::get('company_experience', '5+') }}</p>
                    <p class="text-amber-100">Tahun Pengalaman</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Visi & Misi</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow-lg">
                <div class="w-14 h-14 bg-amber-500 rounded-full flex items-center justify-center mb-6">
                    <span class="text-2xl">🎯</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Visi</h3>
                <p class="text-gray-600 dark:text-gray-300">
                    {{ Setting::get('vision', '') }}
                </p>
            </div>

            <div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow-lg">
                <div class="w-14 h-14 bg-amber-500 rounded-full flex items-center justify-center mb-6">
                    <span class="text-2xl">🚀</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Misi</h3>
                <ul class="text-gray-600 dark:text-gray-300 space-y-2">
                    @for($i = 1; $i <= 4; $i++)
                        @if(Setting::get("mission_{$i}"))
                            <li>• {{ Setting::get("mission_{$i}") }}</li>
                        @endif
                    @endfor
                </ul>
            </div>
        </div>
    </div>
</section>

@if($facilities->count() > 0)
<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">{{ Setting::get('about_facilities_title', 'Fasilitas Kami') }}</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">{{ Setting::get('about_facilities_subtitle', 'Fasilitas lengkap untuk pengalaman berkuda terbaik') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ min($facilities->count(), 4) }} gap-8">
            @foreach($facilities as $facility)
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-amber-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl">{{ $facility->icon ?? '✨' }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">{{ $facility->title }}</h3>
                    <p class="text-gray-600 dark:text-gray-300">{{ $facility->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($tips->count() > 0)
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-white mb-4">{{ Setting::get('about_tips_title', 'Tips untuk Pemula') }}</h2>
            <p class="text-xl text-gray-400">{{ Setting::get('about_tips_subtitle', 'Persiapan sebelum berkuda') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ min($tips->count(), 4) }} gap-8">
            @foreach($tips as $index => $tip)
                <div class="bg-gray-800 p-6 rounded-2xl">
                    <div class="text-amber-400 text-3xl font-bold mb-4">0{{ $index + 1 }}</div>
                    <h3 class="text-lg font-bold text-white mb-2">{{ $tip->title }}</h3>
                    <p class="text-gray-400">{{ $tip->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="py-20 bg-amber-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Siap Bergabung?</h2>
        <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">
            Jadilah bagian dari komunitas pecinta kuda di Batam
        </p>
        <a href="https://wa.me/{{ Setting::get('whatsapp', '6285364286984') }}" target="_blank" class="bg-white text-amber-600 px-8 py-4 rounded-full font-semibold text-lg hover:bg-amber-50 transition inline-block">
            💬 Hubungi Kami Sekarang
        </a>
    </div>
</section>
@endsection
