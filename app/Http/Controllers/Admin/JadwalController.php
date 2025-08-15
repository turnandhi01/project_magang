<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Petugas;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
{
    $query = Jadwal::with('petugas');

    if ($request->filled('tanggal')) {
        $query->whereDate('tanggal', $request->tanggal);
    }

    if ($request->filled('petugas')) {
    $query->where('id_petugas', $request->petugas);
}


    $jadwal = $query->orderBy('tanggal', 'desc')->get();
    $daftar_petugas = Petugas::all();

    return view('admin.jadwal.index', compact('jadwal', 'daftar_petugas'));
}

   public function store(Request $request)
{
    $request->validate([
        'id_petugas' => 'required|exists:petugas,id',
        'tanggal' => 'required|date',
        'lokasi' => 'required|string|max:255',
        'keterangan' => 'nullable|string',
    ]);

    Jadwal::create([
        'id_petugas' => $request->id_petugas,
        'tanggal' => $request->tanggal,
        'lokasi' => $request->lokasi,
        'keterangan' => $request->keterangan,
    ]);

    return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
}

public function edit($id)
{
    $jadwal = Jadwal::findOrFail($id);
    $petugas = Petugas::all();

    return view('admin.jadwal.edit', [
        'jadwal' => $jadwal,
        'petugas' => $petugas
    ]);
}

public function create()
{
    $petugas = Petugas::all(); // agar bisa pilih petugas

    return view('admin.jadwal.create', compact('petugas'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'lokasi' => 'required|string|max:255',
        'tanggal' => 'required|date',
        'keterangan' => 'nullable|string|max:255',
    ]);

    $jadwal = Jadwal::findOrFail($id);
    $jadwal->update($request->all());

    return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
}



    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
