@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-indigo-700 flex items-center gap-2">
            ➕ Tambah Petugas
        </h2>
    </div>

    {{-- Notifikasi error --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4 border border-red-300">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Petugas --}}
    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('admin.petugas.store') }}" method="POST">
            @csrf

            {{-- Nama --}}
            <div class="mb-4">
                <label for="nama" class="block text-sm font-medium text-gray-700">👤 Nama</label>
                <input type="text" name="nama" id="nama"
                    class="w-full mt-1 px-4 py-2 border rounded shadow-sm focus:outline-none focus:ring focus:border-indigo-300"
                    value="{{ old('nama') }}" required>
            </div>

            {{-- No HP --}}
            <div class="mb-4">
                <label for="no_hp" class="block text-sm font-medium text-gray-700">📞 Nomor HP</label>
                <input type="text" name="no_hp" id="no_hp"
                    class="w-full mt-1 px-4 py-2 border rounded shadow-sm focus:outline-none focus:ring focus:border-indigo-300"
                    value="{{ old('no_hp') }}" required>
            </div>

            {{-- Alamat --}}
            <div class="mb-4">
                <label for="alamat" class="block text-sm font-medium text-gray-700">🏠 Alamat</label>
                <textarea name="alamat" id="alamat" rows="3"
                    class="w-full mt-1 px-4 py-2 border rounded shadow-sm focus:outline-none focus:ring focus:border-indigo-300"
                    placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
            </div>

            {{-- Jabatan --}}
            <div class="mb-6">
                <label for="jabatan" class="block text-sm font-medium text-gray-700">💼 Jabatan</label>
                <input type="text" name="jabatan" id="jabatan"
                    class="w-full mt-1 px-4 py-2 border rounded shadow-sm focus:outline-none focus:ring focus:border-indigo-300"
                    value="{{ old('jabatan', $petugas->jabatan ?? '') }}" required>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between items-center">
                <a href="{{ route('admin.petugas.index') }}"
                   class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow transition">
                   🔙 Kembali
                </a>
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded shadow transition">
                    💾 Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
