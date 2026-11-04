@extends('admin.layouts.app')

@section('title', 'Detail Pesan')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.contacts.index') }}" class="text-amber-600 hover:text-amber-700 font-medium">&larr; Kembali ke Pesan</a>
    <h1 class="text-3xl font-bold text-gray-900 mt-2">Detail Pesan</h1>
</div>

<div class="bg-white rounded-xl shadow-sm p-6 max-w-3xl">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $contact->subject ?? 'Tanpa Subjek' }}</h2>
                <p class="text-sm text-gray-400 mt-1">{{ $contact->created_at->format('d M Y H:i') }}</p>
            </div>
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm border border-red-300 px-4 py-2 rounded-lg hover:bg-red-50 transition">
                    Hapus Pesan
                </button>
            </form>
        </div>

        <div class="border-t pt-6">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-sm font-medium text-gray-500">Nama</p>
                    <p class="text-gray-900 font-medium">{{ $contact->name }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Email</p>
                    <p class="text-gray-900">
                        <a href="mailto:{{ $contact->email }}" class="text-amber-600 hover:text-amber-700">{{ $contact->email }}</a>
                    </p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Telepon</p>
                    <p class="text-gray-900">{{ $contact->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Status</p>
                    @if($contact->is_read)
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">Dibaca</span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Baru</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="border-t pt-6">
            <p class="text-sm font-medium text-gray-500 mb-3">Pesan</p>
            <div class="bg-gray-50 rounded-lg p-6">
                <p class="text-gray-900 whitespace-pre-wrap">{{ $contact->message }}</p>
            </div>
        </div>

        <div class="border-t pt-6">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject ?? 'Balasan Pesan' }}" class="bg-amber-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-amber-600 transition inline-block">
                Balas via Email
            </a>
        </div>
    </div>
</div>
@endsection
