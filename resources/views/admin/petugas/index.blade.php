@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <h2 class="text-3xl font-bold text-indigo-700 flex items-center gap-2">
            <svg class="w-6 h-6 text-indigo-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17 20h5v-2a4 4 0 00-3-3.87M9 20h6M6 20H4a2 2 0 01-2-2v-2a4 4 0 013-3.87m4-2.13V4a4 4 0 118 0v8" />
            </svg>
            Daftar Petugas
        </h2>
        <div class="flex gap-2">
            <a href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow transition">
                🔙 Kembali
            </a>
            <a href="{{ route('admin.petugas.create') }}"
                class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow transition">
                ➕ Tambah Petugas
            </a>
        </div>
    </div>

    {{-- Filter --}}
    {{-- Filter --}}
<form method="GET" onsubmit="return validateFilter()" class="mb-4">
    <div class="flex flex-col sm:flex-row items-center gap-2">
        <input type="text" id="filter_nama" name="filter_nama" placeholder="Cari nama petugas..."
            value="{{ request('filter_nama') }}"
            class="w-full sm:w-1/3 px-4 py-2 border rounded shadow-sm focus:outline-none focus:ring focus:border-indigo-300">
        <button type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded shadow transition">
            🔍 Filter
        </button>
        <a href="{{ route('admin.petugas.index') }}"
   class="bg-blue-800 hover:bg-blue-900 text-white px-4 py-2 rounded shadow transition">
   ♻️ Reset
</a>
    </div>
</form>

{{-- Script validasi --}}
<script>
    function validateFilter() {
        const input = document.getElementById('filter_nama').value.trim();
        if (input === '') {
            alert('Masukkan nama petugas terlebih dahulu untuk melakukan filter.');
            return false; // Mencegah pengiriman form
        }
        return true;
    }
</script>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel --}}
    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">#</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">👤 Nama</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">📞 No. HP</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">🏠 Alamat</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">💼 Jabatan</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">⚙️ Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($petugas as $i => $p)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $i + 1 }}</td>
                        <td class="px-6 py-4">{{ $p->nama }}</td>
                        <td class="px-6 py-4">{{ $p->no_hp }}</td>
                        <td class="px-6 py-4">{{ $p->alamat ?? '-' }}</td>
                         <td class="px-6 py-4">{{ $p->jabatan }}</td>
                        <td class="px-6 py-4 flex space-x-2">
                            <a href="{{ route('admin.petugas.edit', $p->id) }}"
                               class="bg-blue-500 hover:bg-blue-600 text-white text-sm px-3 py-1 rounded shadow">
                               ✏️ Edit
                            </a>
                            <form action="{{ route('admin.petugas.destroy', $p->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus petugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded shadow">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Belum ada data petugas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
