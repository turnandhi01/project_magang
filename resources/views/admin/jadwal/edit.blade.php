@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-6">
    <h2 class="text-2xl font-bold mb-4">Edit Jadwal</h2>

    <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        {{-- Pilih Petugas --}}
        <div>
            <label class="block mb-1">Petugas</label>
            <select name="id_petugas" class="w-full border p-2 rounded" required>
                <option value="">-- Pilih Petugas --</option>
                @foreach($petugas as $p)
                    <option value="{{ $p->id }}" {{ $jadwal->id_petugas == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1">Tanggal</label>
            <input type="date" name="tanggal" class="w-full border p-2 rounded" value="{{ $jadwal->tanggal }}" required>
        </div>

        <div>
            <label class="block mb-1">Lokasi</label>
            <input type="text" name="lokasi" class="w-full border p-2 rounded" value="{{ $jadwal->lokasi }}" required>
        </div>

        <div>
            <label class="block mb-1">Keterangan</label>
            <textarea name="keterangan" class="w-full border p-2 rounded" rows="2">{{ $jadwal->keterangan }}</textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('admin.jadwal.index') }}" class="text-gray-600 hover:underline">← Kembali</a>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update</button>
        </div>
    </form>
</div>
@endsection
