@extends('admin.layouts.app')

@section('title', 'Edit Pengaturan')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.settings.index') }}" class="text-amber-600 hover:text-amber-700 font-medium">&larr; Kembali</a>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit Pengaturan</h1>
    <p class="text-gray-500">Ubah data pengaturan</p>
</div>

<div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.settings.update', $setting) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="key" class="block text-sm font-medium text-gray-700 mb-2">Key <span class="text-red-500">*</span></label>
                <input type="text" name="key" id="key" value="{{ old('key', $setting->key) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('key') border-red-500 @enderror"
                    placeholder="contoh: site_name">
                @error('key')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="value" class="block text-sm font-medium text-gray-700 mb-2">Value</label>
                <textarea name="value" id="value" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('value') border-red-500 @enderror"
                    placeholder="Masukkan nilai pengaturan">{{ old('value', $setting->value) }}</textarea>
                @error('value')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                <input type="text" name="type" id="type" value="{{ old('type', $setting->type) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('type') border-red-500 @enderror"
                    placeholder="contoh: text, number, image">
                @error('type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" class="bg-amber-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-amber-600 transition">
                    Update
                </button>
                <a href="{{ route('admin.settings.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
