@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-10 px-6">
    <div class="bg-white shadow-xl rounded-2xl p-8">
        {{-- Judul --}}
        <div class="mb-6 border-b pb-4 flex items-center gap-3">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 4v16m8-8H4" />
            </svg>
            <h2 class="text-2xl font-semibold text-blue-700">Tambah Laporan Petugas</h2>
        </div>

        {{-- Form --}}
        <form action="{{ route('admin.laporan.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Jadwal --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">📅 Jadwal</label>
                <select name="jadwal_id" required
                    class="w-full border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg shadow-sm">
                    <option value="">-- Pilih Jadwal --</option>
                    @foreach($jadwal as $j)
                        <option value="{{ $j->id }}">{{ $j->tanggal }} - {{ $j->lokasi }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Petugas --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">👷 Petugas</label>
                <select name="petugas_id" required
                    class="w-full border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg shadow-sm">
                    <option value="">-- Pilih Petugas --</option>
                    @foreach($petugas as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">📌 Status</label>
                <input type="text" name="status" required
                    class="w-full border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg shadow-sm p-2"
                    placeholder="Contoh: selesai, tertunda, batal">
            </div>

            {{-- Catatan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">📝 Catatan</label>
                <textarea name="catatan" rows="3"
                    class="w-full border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg shadow-sm p-2"
                    placeholder="Opsional catatan tambahan..."></textarea>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between items-center pt-4">
    <a href="{{ route('admin.laporan.index') }}"
       class="inline-flex items-center bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-4 py-2 rounded-lg shadow transition">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali
    </a>

    <button type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
        💾 Simpan Laporan
    </button>
</div>

        </form>
    </div>
</div>
@endsection
