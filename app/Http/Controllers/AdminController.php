<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Petugas;
use App\Models\Laporan;

class AdminController extends Controller
{
    public function index()
    {
        $totalJadwal = Jadwal::count();
        $jumlahPetugas = Petugas::count();
        $jadwalHariIni = Jadwal::whereDate('tanggal', now())->count();
        $laporanBulanIni = Laporan::whereMonth('created_at', now()->month)->count();

        return view('admin.dashboard', compact(
            'totalJadwal',
            'jumlahPetugas',
            'jadwalHariIni',
            'laporanBulanIni'
        ));
    }
}
