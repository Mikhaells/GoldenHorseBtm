@extends('admin.layouts.app')

@section('title', 'Edit Layanan')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.services.index') }}" class="text-amber-600 hover:text-amber-700 font-medium">&larr; Kembali</a>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit Layanan</h1>
    <p class="text-gray-500">Ubah data layanan</p>
</div>

<div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Layanan <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('name') border-red-500 @enderror"
                    placeholder="Masukkan nama layanan">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('description') border-red-500 @enderror"
                    placeholder="Masukkan deskripsi layanan">{{ old('description', $service->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="price" id="price" value="{{ old('price', $service->price) }}" required min="0"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('price') border-red-500 @enderror"
                    placeholder="contoh: 100000">
                @error('price')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price_note" class="block text-sm font-medium text-gray-700 mb-2">Catatan Harga</label>
                <input type="text" name="price_note" id="price_note" value="{{ old('price_note', $service->price_note) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('price_note') border-red-500 @enderror"
                    placeholder="contoh: per bulan, per sesi, atau Variatif">
                <p class="text-sm text-gray-400 mt-1">Opsional. Jika diisi "Variatif", harga akan ditampilkan sebagai "Variatif".</p>
                @error('price_note')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Foto Layanan</label>
                @if($service->image_path)
                    <div class="mb-3 h-40 w-56 rounded-lg overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/*"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('image') border-red-500 @enderror">
                <p class="text-sm text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah foto. Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-amber-500 border-gray-300 rounded focus:ring-amber-500">
                <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">Aktif</label>
            </div>

            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" class="bg-amber-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-amber-600 transition">
                    Update
                </button>
                <a href="{{ route('admin.services.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
