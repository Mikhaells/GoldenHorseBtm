@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    use App\Models\Setting;
    $siteLogo = Setting::get('logo_path');
    $companyName = Setting::get('company_name', 'Golden Horse Batam');
@endphp
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-500">Selamat datang di Admin Panel Golden Horse Batam</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Layanan</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['services'] }}</p>
            </div>
            <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center">
                <span class="text-2xl">🐴</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Galeri</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['galleries'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <span class="text-2xl">🖼️</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Testimoni</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['testimonials'] }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <span class="text-2xl">💬</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Pesan Masuk</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['contacts'] }}</p>
                @if($stats['contacts_unread'] > 0)
                    <p class="text-xs text-red-500">{{ $stats['contacts_unread'] }} belum dibaca</p>
                @endif
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <span class="text-2xl">📬</span>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Pesan Terbaru</h2>
        @if($recentContacts->count() > 0)
            <div class="space-y-4">
                @foreach($recentContacts as $contact)
                    <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-lg {{ !$contact->is_read ? 'border-l-4 border-amber-500' : '' }}">
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold flex-shrink-0">
                            {{ substr($contact->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900">{{ $contact->name }}</p>
                            <p class="text-sm text-gray-500 truncate">{{ $contact->message }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $contact->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('admin.contacts.index') }}" class="block text-center text-amber-600 hover:text-amber-700 mt-4 font-medium">
                Lihat Semua Pesan →
            </a>
        @else
            <p class="text-gray-500 text-center py-4">Belum ada pesan</p>
        @endif
    </div>

    <div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Logo Website</h2>
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                @if($siteLogo)
                    <div class="h-16 w-16 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 flex items-center justify-center">
                        <img src="{{ asset('storage/' . $siteLogo) }}" alt="{{ $companyName }}" class="w-full h-full object-contain">
                    </div>
                @else
                    <div class="h-16 w-16 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center text-3xl">🐴</div>
                @endif
                <div>
                    <p class="font-medium text-gray-900">{{ $companyName }}</p>
                    <p class="text-sm text-gray-500">Logo tampil di navbar & footer</p>
                </div>
            </div>
            <a href="{{ route('admin.settings.general') }}" class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-amber-600 transition">
                Ganti Logo
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Akses Cepat</h2>
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('admin.settings.general') }}" class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg hover:bg-amber-50 transition">
                <span class="text-2xl">🏷️</span>
                <span class="font-medium text-gray-700">Logo & Info</span>
            </a>
            <a href="{{ route('admin.services.create') }}" class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg hover:bg-amber-50 transition">
                <span class="text-2xl">➕</span>
                <span class="font-medium text-gray-700">Tambah Layanan</span>
            </a>
            <a href="{{ route('admin.galleries.create') }}" class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg hover:bg-amber-50 transition">
                <span class="text-2xl">📸</span>
                <span class="font-medium text-gray-700">Upload Foto</span>
            </a>
            <a href="{{ route('admin.testimonials.create') }}" class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg hover:bg-amber-50 transition">
                <span class="text-2xl">💬</span>
                <span class="font-medium text-gray-700">Tambah Testimoni</span>
            </a>
        </div>
    </div>
</div>
</div>
@endsection
