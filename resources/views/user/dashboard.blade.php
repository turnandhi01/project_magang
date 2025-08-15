@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="px-8 py-8 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    
    {{-- Header --}}
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 text-white rounded-3xl shadow-2xl p-10 flex flex-col md:flex-row justify-between items-center mb-12 animate-fade-in">
        <div class="flex items-center gap-6">
            <div class="bg-white p-5 rounded-full shadow-md">
                <i class="fas fa-user-tie text-5xl text-indigo-600"></i>
            </div>
            <div>
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight">📋 Dashboard Petugas</h1>
                <p class="mt-2 text-indigo-100 text-lg md:text-xl">
                    Halo, <span class="font-semibold">{{ Auth::user()->name }}</span> 👋 &mdash; Semangat bertugas hari ini!
                </p>
            </div>
        </div>
        <div class="mt-6 md:mt-0 bg-white text-indigo-700 font-semibold px-8 py-3 rounded-full shadow-lg flex items-center gap-3 text-lg hover:scale-105 transition">
            <i class="fas fa-user-circle text-2xl"></i> {{ Auth::user()->name }}
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="mb-10 flex justify-center md:justify-start">
        <a href="{{ url('/petugas/jadwal') }}"
           class="inline-flex items-center gap-3 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-semibold px-8 py-4 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 transform hover:scale-105 text-lg">
            <i class="fas fa-calendar-alt text-xl"></i> Lihat Jadwal Saya
        </a>
    </div>

    {{-- Kartu Informasi --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 mb-12">

       {{-- Jadwal Saya --}}
<a href="{{ url('/petugas/jadwal') }}" 
   class="block bg-white border-t-4 border-indigo-500 rounded-3xl shadow-xl p-8 hover:scale-105 hover:shadow-2xl transition transform duration-300 ease-in-out">

    <div class="flex items-center justify-between">
        <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-xl p-5 shadow-lg hover:scale-105 transform transition text-white">
            <div class="text-sm font-semibold">Total Jadwal</div>
            <div id="jadwal-counter" class="text-3xl font-bold mt-2">0</div>
        </div>
        <div class="bg-indigo-100 p-5 rounded-full">
            <i class="fas fa-calendar-alt text-4xl text-indigo-500"></i>
        </div>
    </div>

    <p class="mt-4 text-indigo-500 text-base font-semibold flex items-center gap-2">
        <i class="fas fa-eye"></i> Lihat Detail
    </p>
</a>

{{-- Animasi angka --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let target = {{ $totalJadwal ?? 1 }}; // total dari controller
        let counter = document.getElementById("jadwal-counter");
        let count = 1;

        // Kecepatan (ms) - semakin kecil semakin cepat
        let speed = target > 0 ? Math.max(10, 1000 / target) : 50;

        let interval = setInterval(() => {
            count++;
            counter.textContent = count;

            if (count >= target) {
                clearInterval(interval);
            }
        }, speed);
    });
</script>


        {{-- Laporan Selesai --}}
        <div class="bg-white border-t-4 border-green-500 rounded-3xl shadow-xl p-8 hover:scale-105 hover:shadow-2xl transition transform duration-300 ease-in-out">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg text-gray-500">✅ Laporan Selesai</p>
                    <h3 class="text-5xl font-extrabold text-green-600 mt-2">{{ $laporanSelesai ?? 0 }}</h3>
                </div>
                <div class="bg-green-100 p-5 rounded-full">
                    <i class="fas fa-check-circle text-4xl text-green-500"></i>
                </div>
            </div>
        </div>

        {{-- Status Tugas --}}
        <div class="bg-white border-t-4 border-yellow-400 rounded-3xl shadow-xl p-8 hover:scale-105 hover:shadow-2xl transition transform duration-300 ease-in-out">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-lg text-gray-500">🛠️ Status Tugas</p>
                    <h3 class="text-5xl font-extrabold text-yellow-500 mt-2">{{ $statusTugas ?? 'Aktif' }}</h3>
                </div>
                <div class="bg-yellow-100 p-5 rounded-full">
                    <i class="fas fa-tasks text-4xl text-yellow-500"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Tambahan --}}
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-indigo-200 p-8 rounded-3xl shadow-lg hover:shadow-xl transition">
        <h4 class="text-2xl font-semibold text-indigo-800 mb-4 flex items-center gap-3">
            <i class="fas fa-info-circle text-2xl"></i> Informasi Terkini
        </h4>
        <p class="text-gray-700 leading-relaxed text-lg">
            📣 Jangan lupa mengecek jadwal tugas harian dan segera melaporkan hasil kegiatan ke sistem. 
            Jika mengalami kendala, hubungi admin melalui menu kontak atau aplikasi pesan internal. 
            Tetap semangat dan jaga kesehatan! 💪
        </p>
    </div>

</div>
@endsection
