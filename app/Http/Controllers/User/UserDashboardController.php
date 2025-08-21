<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil jumlah jadwal berdasarkan user_id (petugas yang login)
        $totalJadwal = Jadwal::where('id_petugas', $user->id)->count();

        return view('user.dashboard', compact('user', 'totalJadwal'));
        return view('petugas.dashboard', [
    'totalJadwal' => $totalJadwal,
    'labels' => $labels, // contoh ['Sen','Sel','Rab','Kam','Jum','Sab','Min']
    'data' => $data     // contoh [2,5,3,6,1,0,4]
]);

    }
}
