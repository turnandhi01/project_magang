@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-purple-700 flex items-center gap-2">
            <svg class="w-6 h-6 text-purple-700" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            Daftar Jadwal
        </h2>
        <a href="{{ route('admin.jadwal.create') }}"
            class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-full shadow transition">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
            </svg>
            Tambah Jadwal
        </a>
    </div>

    {{-- Filter dan Tombol Kembali --}}
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-4">
        <a href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow transition">
            🔙 Kembali
        </a>

        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="flex flex-wrap gap-2 items-center">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                class="border rounded px-3 py-2 text-sm" placeholder="Filter Tanggal">

           <select name="petugas" class="border rounded px-3 py-2 text-sm">
    <option value="">-- Semua Petugas --</option>
    @foreach($daftar_petugas as $p)
        <option value="{{ $p->id }}" {{ request('petugas') == $p->id ? 'selected' : '' }}>
            {{ $p->nama ?? '-' }}
        </option>
    @endforeach
</select>


            <button type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm shadow">
                🔍 Filter
            </button>

            <a href="{{ route('admin.jadwal.index') }}"
                class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded text-sm shadow transition">
                ♻️ Reset
            </a>
        </form>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-purple-600 text-white">
                <tr>
                    <th class="py-3 px-4">#</th>
                    <th class="py-3 px-4">👤 Nama Petugas</th>
                    <th class="py-3 px-4">📅 Tanggal</th>
                    <th class="py-3 px-4">📍 Lokasi</th>
                    <th class="py-3 px-4">📝 Keterangan</th>
                    <th class="py-3 px-4">⚙️ Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($jadwal as $index => $j)
                    <tr class="hover:bg-gray-100">
                        <td class="py-3 px-4">{{ $index + 1 }}</td>
                        <td class="py-3 px-4">{{ optional($j->petugas)->nama ?? '-' }}</td>
                        <td class="py-3 px-4">{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</td>
                        <td class="py-3 px-4">{{ $j->lokasi }}</td>
                        <td class="py-3 px-4">{{ $j->keterangan ?? '-' }}</td>
                        <td class="py-3 px-4 flex gap-2">
                            <a href="{{ route('admin.jadwal.edit', $j->id) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded shadow text-sm">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('admin.jadwal.destroy', $j->id) }}" method="POST"
                                onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded shadow text-sm">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 px-4 text-center text-gray-500">Belum ada data jadwal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
