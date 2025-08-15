@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="px-6 py-4">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-indigo-700 to-purple-600 text-white rounded-2xl shadow-xl p-6 flex justify-between items-center mb-6">
        <div>
            <h1 class="text-4xl font-extrabold tracking-wide">📋 Dashboard Admin</h1>
            <p class="text-sm mt-1 text-gray-200 italic">Selamat datang di Sistem Penjadwalan Pengelolaan Sampah 🌿</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="bg-white text-indigo-700 px-4 py-2 rounded-full shadow flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A3 3 0 018 16h8a3 3 0 012.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="font-semibold">
                    {{ Auth::check() ? (Auth::user()->nama ?? Auth::user()->name) : 'Admin' }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        {{-- Sidebar --}}
        <div class="lg:col-span-1">
            @include('layouts.sidebar')
        </div>

        {{-- Konten Dashboard --}}
        <div class="lg:col-span-3">
            <div class="bg-indigo-600 text-white rounded-t-xl px-4 py-3 font-semibold text-lg shadow flex items-center">
                📈 Statistik & Informasi Admin
            </div>

            <div class="bg-white p-6 rounded-b-xl shadow-md mb-6 animate-fade-in">
                {{-- Kartu Statistik --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 text-white">
                    <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-xl p-5 shadow-lg hover:scale-105 transform transition">
                        <div class="text-sm font-semibold">Total Jadwal</div>
                        <div class="text-3xl font-bold mt-2">{{ $totalJadwal }}</div>
                    </div>
                    <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl p-5 shadow-lg hover:scale-105 transform transition">
                        <div class="text-sm font-semibold">Jumlah Petugas</div>
                        <div class="text-3xl font-bold mt-2">{{ $jumlahPetugas }}</div>
                    </div>
                    <div class="bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-xl p-5 shadow-lg hover:scale-105 transform transition">
                        <div class="text-sm font-semibold">Jadwal Hari Ini</div>
                        <div class="text-3xl font-bold mt-2">{{ $jadwalHariIni }}</div>
                    </div>
                    <div class="bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl p-5 shadow-lg hover:scale-105 transform transition">
                        <div class="text-sm font-semibold">Laporan Bulan Ini</div>
                        <div class="text-3xl font-bold mt-2">{{ $laporanBulanIni }}</div>
                    </div>
                </div>

                {{-- Grafik dan Lokasi --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Statistik Mingguan --}}
    <div class="bg-white border rounded-xl shadow p-4">
        <h4 class="text-lg font-semibold text-gray-700 mb-3">📊 Statistik Mingguan</h4>
        <canvas id="weeklyChart"></canvas>
    </div>
{{-- Lokasi UPTD Pengelolaan Sampah DLH Tulungagung --}}
<div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200 hover:shadow-2xl hover:border-green-500 transition-all duration-300 transform hover:-translate-y-1">
    
    {{-- Header --}}
    <div class="bg-gradient-to-r from-green-700 to-green-500 px-6 py-4 flex items-center gap-3">
        <div class="bg-white text-green-600 rounded-full p-2 shadow-lg ring-2 ring-green-400 animate-pulse">
            ♻️
        </div>
        <h4 class="text-lg font-bold text-white drop-shadow">
            Lokasi UPTD Pengelolaan Sampah DLH Tulungagung
        </h4>
    </div>

    {{-- Map --}}
    <div class="relative group">
        <iframe
            src="https://www.google.com/maps?q=UPTD%20Pengelolaan%20Sampah%20DLH%20Tulungagung&hl=id&z=18&output=embed"
            class="w-full h-64 border-0"
            allowfullscreen
            loading="lazy">
        </iframe>

        {{-- Overlay efek hover --}}
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition duration-300"></div>

        {{-- Tombol Lihat di Google Maps --}}
        <a href="https://www.google.com/maps?q=UPTD%20Pengelolaan%20Sampah%20DLH%20Tulungagung"
           target="_blank"
           class="absolute bottom-4 right-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg text-sm font-medium hover:bg-green-700 transition">
           📍 Lihat di Google Maps
        </a>
    </div>

    {{-- Footer Info --}}
    <div class="px-6 py-4 bg-gray-50">
        <p class="text-sm text-gray-600 leading-relaxed">
            Peta di atas menampilkan lokasi UPTD Pengelolaan Sampah DLH Tulungagung.  
            Klik tombol <span class="font-semibold text-green-600">"Lihat di Google Maps"</span> untuk navigasi.
        </p>
    </div>
</div>

<!-- Tambahkan script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Jumlah Jadwal',
                data: [12, 19, 7, 15, 10, 8, 14],
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true },
                tooltip: { enabled: true }
            }
        }
    });
});
</script>


            {{-- Footer --}}
            <div class="text-center text-gray-600 text-sm mt-6">
                <hr class="my-4">
                <p>© {{ date('Y') }} Sistem Penjadwalan Pengelolaan Sampah - Dinas Lingkungan Hidup. All rights reserved.</p>
            </div>
        </div>
    </div>
</div>

{{-- Animasi --}}
<style>
    .animate-fade-in {
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection
