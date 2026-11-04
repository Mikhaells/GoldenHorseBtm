@extends('admin.layouts.app')

@section('title', 'Edit Hero Section')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.hero-sections.index') }}" class="text-amber-600 hover:text-amber-700 font-medium">&larr; Kembali</a>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit Hero Section</h1>
    <p class="text-gray-500">Ubah data hero section</p>
</div>

<div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.hero-sections.update', $heroSection) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="badge" class="block text-sm font-medium text-gray-700 mb-2">Badge</label>
                <input type="text" name="badge" id="badge" value="{{ old('badge', $heroSection->badge) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('badge') border-red-500 @enderror"
                    placeholder="contoh: #1 Riding Arena">
                @error('badge')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" value="{{ old('title', $heroSection->title) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('title') border-red-500 @enderror"
                    placeholder="Masukkan judul hero">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('description') border-red-500 @enderror"
                    placeholder="Masukkan deskripsi hero">{{ old('description', $heroSection->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image_url" class="block text-sm font-medium text-gray-700 mb-2">URL Gambar</label>
                <input type="text" name="image_url" id="image_url" value="{{ old('image_url', $heroSection->image_url) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('image_url') border-red-500 @enderror"
                    placeholder="https://contoh.com/gambar.jpg">
                @error('image_url')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t pt-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Tombol Utama</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="primary_button_text" class="block text-sm font-medium text-gray-700 mb-2">Teks Tombol</label>
                        <input type="text" name="primary_button_text" id="primary_button_text" value="{{ old('primary_button_text', $heroSection->primary_button_text) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('primary_button_text') border-red-500 @enderror"
                            placeholder="Booking Sekarang">
                        @error('primary_button_text')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="primary_button_url" class="block text-sm font-medium text-gray-700 mb-2">URL Tombol</label>
                        <input type="text" name="primary_button_url" id="primary_button_url" value="{{ old('primary_button_url', $heroSection->primary_button_url) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('primary_button_url') border-red-500 @enderror"
                            placeholder="/booking">
                        @error('primary_button_url')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="border-t pt-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Tombol Kedua</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="secondary_button_text" class="block text-sm font-medium text-gray-700 mb-2">Teks Tombol</label>
                        <input type="text" name="secondary_button_text" id="secondary_button_text" value="{{ old('secondary_button_text', $heroSection->secondary_button_text) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('secondary_button_text') border-red-500 @enderror"
                            placeholder="Lihat Galeri">
                        @error('secondary_button_text')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="secondary_button_url" class="block text-sm font-medium text-gray-700 mb-2">URL Tombol</label>
                        <input type="text" name="secondary_button_url" id="secondary_button_url" value="{{ old('secondary_button_url', $heroSection->secondary_button_url) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('secondary_button_url') border-red-500 @enderror"
                            placeholder="/galeri">
                        @error('secondary_button_url')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $heroSection->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-amber-500 border-gray-300 rounded focus:ring-amber-500">
                <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">Aktif</label>
            </div>

            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" class="bg-amber-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-amber-600 transition">
                    Update
                </button>
                <a href="{{ route('admin.hero-sections.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
