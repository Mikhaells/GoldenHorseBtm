@extends('admin.layouts.app')

@section('title', 'Pesan')

@section('content')
<div class="mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Pesan</h1>
        <p class="text-gray-500">Kelola pesan dari pengunjung</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subjek</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($contacts as $contact)
                <tr class="hover:bg-gray-50 {{ !$contact->is_read ? 'bg-amber-50' : '' }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $contact->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $contact->name }}
                        @if(!$contact->is_read)
                            <span class="ml-1 w-2 h-2 bg-amber-500 rounded-full inline-block"></span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $contact->email }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $contact->subject ?? '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($contact->is_read)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">Dibaca</span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Baru</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $contact->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="text-blue-600 hover:text-blue-800 font-medium">Lihat</a>
                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">Belum ada pesan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())
    <div class="p-6 border-t border-gray-100">
        {{ $contacts->links() }}
    </div>
    @endif
</div>
@endsection
