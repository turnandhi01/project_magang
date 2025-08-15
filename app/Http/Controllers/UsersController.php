<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search ?? '';
        $perPage = $request->perPage ?? 10;

        $users = User::where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->latest()
                    ->paginate($perPage);

        return view('users.index', compact('users', 'search', 'perPage'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required',
            'level'    => 'required',
        ]);

        User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'level'             => $request->level,
            'email_verified_at' => $request->email_verified_at,
            'remember_token'    => $request->remember_token,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'level'    => 'required',
        ]);

        $user->name              = $request->name;
        $user->email             = $request->email;
        $user->level             = $request->level;
        $user->email_verified_at = $request->email_verified_at;

        if ($request->password && $request->password !== '*****') {
            $user->password = Hash::make($request->password);
        }

        $user->remember_token = $request->remember_token;
        $user->save();

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        try {
            User::findOrFail($id)->delete();
            return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
        } catch (\Throwable $th) {
            return redirect()->route('users.index')->with('error', 'Data terkait, tidak dapat dihapus');
        }
    }
}