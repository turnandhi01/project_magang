@extends('layouts.app')

@section('title', 'Edit Data Petugas')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-6">
    {{-- Judul --}}
    <div class="mb-10">
        <h2 class="text-3xl font-extrabold text-indigo-700 flex items-center gap-2">
            ✏️ Edit Data Petugas
        </h2>
        <p class="text-gray-500">Perbarui informasi lengkap petugas.</p>
    </div>

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <div class="bg-white shadow-xl rounded-xl p-8 border border-gray-200">
        <form action="{{ route('admin.petugas.update', $petugas->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Grid Form --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama --}}
                <div>
                    <label for="nama" class="block text-sm font-semibold text-gray-700 mb-1">👤 Nama Lengkap</label>
                    <input type="text" name="nama" id="nama"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400"
                        placeholder="Masukkan nama lengkap" value="{{ old('nama', $petugas->nama) }}" required>
                </div>

                {{-- Nomor HP --}}
                <div>
                    <label for="no_hp" class="block text-sm font-semibold text-gray-700 mb-1">📞 Nomor HP</label>
                    <input type="text" name="no_hp" id="no_hp"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400"
                        placeholder="08xxxxxxxxxx" value="{{ old('no_hp', $petugas->no_hp) }}" required>
                </div>

                {{-- Alamat --}}
                <div class="md:col-span-2">
                    <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-1">🏠 Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400"
                        placeholder="Contoh: Jl. Merdeka No. 123, Bandung" required>{{ old('alamat', $petugas->alamat) }}</textarea>
                </div>

                {{-- Jabatan --}}
                <div class="md:col-span-2">
                    <label for="jabatan" class="block text-sm font-semibold text-gray-700 mb-1">💼 Jabatan</label>
                    <input type="text" name="jabatan" id="jabatan"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400"
                        placeholder="Contoh: Koordinator Lapangan" value="{{ old('jabatan', $petugas->jabatan ?? '') }}" required>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between mt-10">
                <a href="{{ route('admin.petugas.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium rounded-lg shadow transition">
                    🔙 Kembali
                </a>
                <button type="submit"
                    class="inline-flex items-center px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow transition">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
