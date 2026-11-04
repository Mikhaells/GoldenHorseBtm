@extends('admin.layouts.app')

@section('title', 'Pengaturan Umum')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.settings.index') }}" class="text-amber-600 hover:text-amber-700 font-medium">&larr; Kembali</a>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Pengaturan Umum</h1>
    <p class="text-gray-500">Kelola logo dan informasi perusahaan yang tampil di website</p>
</div>

<div class="bg-white rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('admin.settings.general.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-8">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Identitas & Logo</h2>

                <div class="mb-6">
                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Logo / Foto Brand</label>
                    <div class="flex items-center space-x-4">
                        @if(!empty($settings['logo_path']))
                            <div class="h-20 w-20 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 flex items-center justify-center">
                                <img src="{{ asset('storage/' . $settings['logo_path']) }}" alt="Logo" class="w-full h-full object-contain">
                            </div>
                        @else
                            <div class="h-20 w-20 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center text-3xl">
                                🐴
                            </div>
                        @endif
                        <div class="flex-1">
                            <input type="file" name="logo" id="logo" accept="image/*"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('logo') border-red-500 @enderror">
                            <p class="text-sm text-gray-400 mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB. Kosongkan jika tidak ingin mengubah logo.</p>
                        </div>
                    </div>
                    @error('logo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan</label>
                    <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $settings['company_name'] ?? '') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="contoh: Golden Horse Batam">
                </div>

                <div class="mt-4">
                    <label for="company_tagline" class="block text-sm font-medium text-gray-700 mb-2">Tagline</label>
                    <input type="text" name="company_tagline" id="company_tagline" value="{{ old('company_tagline', $settings['company_tagline'] ?? '') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="contoh: Sekolah Berkuda Pertama di Batam">
                </div>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Deskripsi</h2>

                <div>
                    <label for="company_description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Perusahaan</label>
                    <textarea name="company_description" id="company_description" rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="Deskripsi yang tampil di footer website">{{ old('company_description', $settings['company_description'] ?? '') }}</textarea>
                </div>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Kontak</h2>

                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                    <textarea name="address" id="address" rows="2"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                        placeholder="Alamat lengkap">{{ old('address', $settings['address'] ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $settings['phone'] ?? '') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                            placeholder="contoh: +62 853 6428 6984">
                    </div>
                    <div>
                        <label for="whatsapp" class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                            placeholder="contoh: 6285364286984">
                    </div>
                    <div>
                        <label for="operating_hours" class="block text-sm font-medium text-gray-700 mb-2">Jam Operasional</label>
                        <input type="text" name="operating_hours" id="operating_hours" value="{{ old('operating_hours', $settings['operating_hours'] ?? '') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                            placeholder="contoh: 09.00 - 18.00 WIB">
                    </div>
                    <div>
                        <label for="instagram" class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                        <input type="text" name="instagram" id="instagram" value="{{ old('instagram', $settings['instagram'] ?? '') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                            placeholder="contoh: https://www.instagram.com/goldenhorsebtm/">
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4 pt-4">
                <button type="submit" class="bg-amber-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-amber-600 transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.settings.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection