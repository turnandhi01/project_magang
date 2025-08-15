<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Jadwal;
use App\Models\Petugas;
use Illuminate\Http\Request;
use PDF;


class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Laporan::with(['petugas', 'jadwal'])->latest()->get();
        return view('admin.laporan.index', compact('laporan'));
    }

    public function create()
    {
        $jadwal = Jadwal::all();
        $petugas = Petugas::all();
        return view('admin.laporan.create', compact('jadwal', 'petugas'));
    }

    public function edit($id)
{
    $laporan = Laporan::findOrFail($id);
    $jadwal = Jadwal::all();
    $petugas = Petugas::all();

    return view('admin.laporan.edit', compact('laporan', 'jadwal', 'petugas'));
}

   public function update(Request $request, $id)
{
    $request->validate([
        'jadwal_id' => 'required|exists:jadwal,id',
        'petugas_id' => 'required|exists:petugas,id',
        'status' => 'required|string',
        'catatan' => 'nullable|string',
    ]);

    $laporan = Laporan::findOrFail($id);
    $laporan->update($request->all());

    return redirect()->route('admin.laporan.index')->with('success', 'Laporan berhasil diperbarui.');
}

public function store(Request $request)
{
    $request->validate([
        'jadwal_id' => 'required|exists:jadwals,id',  // Perhatikan penulisan nama tabel
        'petugas_id' => 'required|exists:petugas,id',
        'status' => 'required|string',
        'catatan' => 'nullable|string',
    ]);

    Laporan::create($request->all());

    return redirect()->route('admin.laporan.index')->with('success', 'Laporan berhasil ditambahkan.');
}

   public function cetakPDF()
    {
        $laporan = Laporan::with('jadwal', 'petugas')->get();
        $pdf = PDF::loadView('admin.laporan.pdf', compact('laporan'));
        return $pdf->download('laporan_petugas.pdf');
    }

    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->delete();
        return redirect()->route('admin.laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
