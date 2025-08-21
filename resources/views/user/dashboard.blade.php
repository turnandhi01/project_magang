@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="px-6 md:px-12 py-10 bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">
    
    {{-- Header --}}
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 text-white rounded-3xl shadow-2xl p-10 flex flex-col md:flex-row justify-between items-center mb-12 relative overflow-hidden">
        <div class="absolute -top-20 -left-20 w-72 h-72 bg-white/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-yellow-200/20 rounded-full blur-3xl"></div>
        <div class="flex items-center gap-6 relative z-10">
            <div class="bg-white/90 backdrop-blur-md p-6 rounded-full shadow-lg animate-bounce">
                <i class="fas fa-user-tie text-5xl text-indigo-600"></i>
            </div>
            <div>
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight drop-shadow-md">📋 Dashboard Petugas</h1>
                <p class="mt-3 text-indigo-100 text-lg md:text-xl">
                    Halo, <span class="font-semibold text-yellow-200">{{ Auth::user()->name }}</span> 👋  
                    <br>Semangat bertugas hari ini!
                </p>
            </div>
        </div>
        <div class="mt-6 md:mt-0 bg-white/90 backdrop-blur-md text-indigo-700 font-bold px-8 py-3 rounded-full shadow-xl flex items-center gap-3 text-lg hover:scale-110 hover:bg-white transition transform duration-300 cursor-pointer relative z-10">
            <i class="fas fa-user-circle text-2xl"></i> {{ Auth::user()->name }}
        </div>
    </div>

    {{-- Judul Statistik --}}
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-t-2xl px-6 py-4 shadow-lg mb-8 flex items-center gap-3">
        <i class="fas fa-chart-line text-xl"></i>
        <h2 class="text-xl font-semibold tracking-wide">📊 Statistik Petugas</h2>
    </div>

    {{-- Statistik Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        
        {{-- Total Jadwal --}}
        <div class="bg-white/80 backdrop-blur-md border-t-4 border-green-500 rounded-3xl shadow-xl p-8 transform hover:-translate-y-2 hover:shadow-2xl transition duration-500 ease-out">
            <div class="flex flex-col items-center">
                <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-2xl p-6 shadow-lg text-white w-full text-center">
                    <div class="text-lg font-semibold">Total Jadwal</div>
                    <div id="jadwal-counter" class="text-5xl font-extrabold mt-3">0</div>
                </div>
                <a href="{{ url('/petugas/jadwal') }}" class="mt-6 text-green-600 font-semibold flex items-center gap-2 hover:text-green-800">
                    <i class="fas fa-eye"></i> Lihat Detail Jadwal
                </a>
            </div>
        </div>

        {{-- Jadwal Hari Ini --}}
        <div class="bg-white/80 backdrop-blur-md border-t-4 border-indigo-500 rounded-3xl shadow-xl p-8 transform hover:-translate-y-2 hover:shadow-2xl transition duration-500 ease-out">
            <div class="flex flex-col items-center">
                <div class="bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-2xl p-6 shadow-lg text-white w-full text-center">
                    <div class="text-lg font-semibold">Jadwal Hari Ini</div>
                    <div class="text-5xl font-extrabold mt-3">{{ $jadwalHariIni ?? 0 }}</div>
                </div>
                <p class="mt-6 text-indigo-600 font-semibold flex items-center gap-2">
                    <i class="fas fa-calendar-day"></i> Tugas untuk hari ini
                </p>
            </div>
        </div>

        {{-- Jadwal Selesai --}}
        <div class="bg-white/80 backdrop-blur-md border-t-4 border-pink-500 rounded-3xl shadow-xl p-8 transform hover:-translate-y-2 hover:shadow-2xl transition duration-500 ease-out">
            <div class="flex flex-col items-center">
                <div class="bg-gradient-to-br from-pink-400 to-pink-600 rounded-2xl p-6 shadow-lg text-white w-full text-center">
                    <div class="text-lg font-semibold">Jadwal Selesai</div>
                    <div class="text-5xl font-extrabold mt-3">{{ $jadwalSelesai ?? 0 }}</div>
                </div>
                <p class="mt-6 text-pink-600 font-semibold flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> Total selesai
                </p>
            </div>
        </div>
    </div>

    {{-- Grafik Mingguan --}}
    <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl p-10 relative overflow-hidden">
        <h4 class="text-2xl font-bold text-gray-700 mb-6 flex items-center gap-2">
            📈 Statistik Mingguan
        </h4>
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-purple-200 rounded-full opacity-40 blur-xl"></div>
        <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-indigo-200 rounded-full opacity-30 blur-xl"></div>
        <canvas id="chartJadwal" height="120"></canvas>
    </div>

    {{-- Footer --}}
    <footer class="mt-16 text-center text-gray-500 text-sm">
        © {{ date('Y') }} <span class="font-semibold text-indigo-600">Sistem Informasi Jadwal Petugas DLH</span>. All rights reserved.
    </footer>

</div>

{{-- Script Animasi & Chart --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Animasi angka total jadwal
        let target = {{ $totalJadwal ?? 1 }};
        let counter = document.getElementById("jadwal-counter");
        let count = 1;
        let speed = target > 1 ? Math.max(10, 1000 / target) : 50;

        let interval = setInterval(() => {
            count++;
            counter.textContent = count;
            if (count >= target) clearInterval(interval);
        }, speed);

        // Grafik Chart.js
        const ctx = document.getElementById('chartJadwal').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels ?? ['Sen','Sel','Rab','Kam','Jum','Sab','Min']) !!},
                datasets: [{
                    label: 'Jumlah Jadwal',
                    data: {!! json_encode($data ?? [5,3,6,2,4,1,7]) !!},
                    borderWidth: 3,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(99,102,241,0.2)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 5,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: { 
                    legend: { display: false }
                },
                scales: { 
                    y: { beginAtZero: true, ticks: { stepSize: 1 } } 
                }
            }
        });
    });
</script>
@endsection
