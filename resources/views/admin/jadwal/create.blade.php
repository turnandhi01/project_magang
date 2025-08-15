@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="max-w-xl mx-auto py-6">
    <h2 class="text-2xl font-bold mb-4 text-green-700">🗓️ Tambah Jadwal Baru</h2>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 border border-red-300 p-4 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jadwal.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded-xl shadow">
        @csrf

        {{-- Pilih Petugas --}}
        <div>
            <label for="id_petugas" class="block mb-1 font-medium">👤 Petugas</label>
            <select name="id_petugas" id="id_petugas" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-green-400" required>
                <option value="">-- Pilih Petugas --</option>
                @foreach($petugas as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal --}}
        <div>
            <label for="tanggal" class="block mb-1 font-medium">📅 Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-green-400" required>
        </div>

        {{-- Lokasi --}}
        <div>
            <label for="lokasi" class="block mb-1 font-medium">📍 Lokasi</label>
            <input type="text" name="lokasi" id="lokasi" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-green-400" required>
        </div>

        {{-- Keterangan --}}
        <div>
            <label for="keterangan" class="block mb-1 font-medium">📝 Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="2" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring focus:border-green-400"></textarea>
        </div>

        <div class="flex justify-between items-center pt-4">
            <a href="{{ route('admin.jadwal.index') }}" class="text-gray-600 hover:underline text-sm">← Kembali</a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">💾 Simpan</button>
        </div>
    </form>
</div>
@endsection
