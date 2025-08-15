<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Petugas;

class PetugasController extends Controller
{
    public function index(Request $request)
{
    $query = Petugas::query();

    if ($request->filled('filter_nama')) {
        $query->where('nama', 'like', '%' . $request->filter_nama . '%');
    }

    $petugas = $query->get();

    return view('admin.petugas.index', compact('petugas'));
}


    public function create()
    {
        return view('admin.petugas.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'no_hp' => 'required',
        'alamat' => 'nullable',
        'jabatan' => 'required', // ← Tambahkan ini
    ]);

    Petugas::create($request->all());

    return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil ditambahkan.');
}


    public function edit($id)
    {
        $petugas = Petugas::findOrFail($id);
        return view('admin.petugas.edit', compact('petugas'));
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required',
        'no_hp' => 'required',
        'alamat' => 'nullable',
        'jabatan' => 'required', // ← Tambahkan ini
    ]);

    $petugas = Petugas::findOrFail($id);
    $petugas->update($request->all());

    return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil diperbarui.');
}


    public function destroy($id)
    {
        $petugas = Petugas::findOrFail($id);
        $petugas->delete();

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas berhasil dihapus.');
    }
}
