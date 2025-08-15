@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">

    {{-- Header dan Tombol --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h2 class="text-3xl font-bold border-b-4 border-green-500 pb-2 flex items-center gap-2">
            📋 Laporan Petugas
        </h2>
        <div class="flex gap-3">
            <a href="{{ route('admin.laporan.create') }}" 
               class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-3 rounded-lg shadow-lg transition transform hover:scale-105">
                ➕ Tambah
            <a href="{{ route('petugas.laporan.cetak') }}"
            download
            class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-3 rounded-lg shadow-lg transition transform hover:scale-105">
                ⬇️ Unduh PDF
            </a>
        </div>
    </div>

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg mb-4 shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol Kembali ke Dashboard --}}
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" 
           class="inline-flex items-center bg-gray-700 hover:bg-gray-800 text-white px-5 py-3 rounded-lg shadow-lg transition transform hover:scale-105">
            🔙 Kembali ke Dashboard
        </a>
    </div>

    {{-- Tabel Laporan --}}
    <div class="bg-white p-8 rounded-2xl shadow-xl overflow-x-auto">
        <table class="min-w-full text-lg text-gray-800 border border-gray-200 rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-green-600 text-white uppercase text-lg">
                    <th class="py-4 px-6 font-semibold">📅 Jadwal</th>
                    <th class="py-4 px-6 font-semibold">👷‍♂️ Petugas</th>
                    <th class="py-4 px-6 font-semibold">📌 Status</th>
                    <th class="py-4 px-6 font-semibold">📝 Catatan</th>
                    <th class="py-4 px-6 font-semibold text-center">⚙️ Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $item)
                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                        <td class="py-4 px-6">{{ $item->jadwal->tanggal ?? '-' }}</td>
                        <td class="py-4 px-6 font-medium">{{ $item->petugas->nama ?? '-' }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-block px-3 py-1 text-sm font-medium rounded-full 
                                {{ $item->status == 'selesai' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-6">{{ $item->catatan ?? '-' }}</td>
                        <td class="py-4 px-6 text-center">
                            <form method="POST" action="{{ route('admin.laporan.destroy', $item->id) }}" class="inline-block">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 text-red-600 hover:bg-red-200 px-4 py-2 rounded-lg transition" 
                                        onclick="return confirm('Yakin ingin menghapus laporan ini?')">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-6 text-lg">
                            Belum ada laporan yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
