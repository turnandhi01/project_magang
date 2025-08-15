<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // === LOGIN ===
    public function showLoginForm()
    {
        return view('auth.login'); // Pastikan file ini ada
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Cek level user
        $user = Auth::user();

        if ($user->level === 'admin') {
            return redirect()->intended('/admin/dashboard');
        } elseif ($user->level === 'user') {
            return redirect()->intended('/user/dashboard');
        } else {
            Auth::logout();
            return redirect('/login')->withErrors(['email' => 'Level user tidak dikenali.']);
        }
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // === SETTING / PROFILE ===
    public function index()
    {
        $idUser = Auth()->user()->id;
        $userFind = User::findOrFail($idUser);
        return view('setting', compact('userFind'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->email = $request->email;

        // Cek password lama
        if (!Hash::check($request->lastPassword, $user->password)) {
            return redirect()->back()->with('error', 'Password Lama Anda Salah');
        }

        // Ganti password jika diisi
        if ($request->filled('password')) {
            if ($request->password != $request->confirmpassword) {
                return redirect()->back()->with('error', 'Konfirmasi Password tidak sama');
            }

            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/setting')->with('success', 'Data Berhasil Diperbarui');
    }
}
