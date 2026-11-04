@extends('admin.layouts.app')

@section('title', 'Edit CTA Section')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.cta-sections.index') }}" class="text-amber-600 hover:text-amber-700 font-medium">&larr; Kembali</a>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit CTA Section</h1>
    <p class="text-gray-500">Ubah data CTA section</p>
</div>

<div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.cta-sections.update', $ctaSection) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" value="{{ old('title', $ctaSection->title) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('title') border-red-500 @enderror"
                    placeholder="Masukkan judul CTA">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('description') border-red-500 @enderror"
                    placeholder="Masukkan deskripsi CTA">{{ old('description', $ctaSection->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="button_text" class="block text-sm font-medium text-gray-700 mb-2">Teks Tombol</label>
                    <input type="text" name="button_text" id="button_text" value="{{ old('button_text', $ctaSection->button_text) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('button_text') border-red-500 @enderror"
                        placeholder="Hubungi Kami">
                    @error('button_text')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="button_url" class="block text-sm font-medium text-gray-700 mb-2">URL Tombol</label>
                    <input type="text" name="button_url" id="button_url" value="{{ old('button_url', $ctaSection->button_url) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('button_url') border-red-500 @enderror"
                        placeholder="/kontak">
                    @error('button_url')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="bg_color" class="block text-sm font-medium text-gray-700 mb-2">Warna Background</label>
                    <input type="color" name="bg_color" id="bg_color" value="{{ old('bg_color', $ctaSection->bg_color) }}"
                        class="w-full h-12 px-2 py-1 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('bg_color') border-red-500 @enderror">
                    @error('bg_color')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $ctaSection->sort_order) }}" min="0"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('sort_order') border-red-500 @enderror">
                    @error('sort_order')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $ctaSection->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-amber-500 border-gray-300 rounded focus:ring-amber-500">
                <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">Aktif</label>
            </div>

            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" class="bg-amber-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-amber-600 transition">
                    Update
                </button>
                <a href="{{ route('admin.cta-sections.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
