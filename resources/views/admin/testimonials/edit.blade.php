@extends('admin.layouts.app')

@section('title', 'Edit Testimoni')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.testimonials.index') }}" class="text-amber-600 hover:text-amber-700 font-medium">&larr; Kembali</a>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Edit Testimoni</h1>
    <p class="text-gray-500">Ubah data testimoni</p>
</div>

<div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="visitor_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Pengunjung <span class="text-red-500">*</span></label>
                <input type="text" name="visitor_name" id="visitor_name" value="{{ old('visitor_name', $testimonial->visitor_name) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('visitor_name') border-red-500 @enderror"
                    placeholder="Masukkan nama pengunjung">
                @error('visitor_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Konten <span class="text-red-500">*</span></label>
                <textarea name="content" id="content" rows="4" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('content') border-red-500 @enderror"
                    placeholder="Masukkan isi testimoni">{{ old('content', $testimonial->content) }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">Rating <span class="text-red-500">*</span></label>
                <select name="rating" id="rating" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('rating') border-red-500 @enderror">
                    <option value="">Pilih Rating</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                    @endfor
                </select>
                @error('rating')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-amber-500 border-gray-300 rounded focus:ring-amber-500">
                <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">Aktif</label>
            </div>

            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" class="bg-amber-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-amber-600 transition">
                    Update
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
