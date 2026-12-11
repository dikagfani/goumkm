<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class AuthController extends Controller
{
    // ── LOGIN ──────────────────────────────────────────────
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::put([
                'user_id' => $user->id_user,
                'nama'    => $user->nama,
                'role'    => $user->role,
            ]);

            return $user->role === 'admin'
                ? redirect('/admin/dashboard')
                : redirect('/umkm/dashboard');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    // ── REGISTER (Step 1 wizard) ───────────────────────────
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',   // min 8 sesuai wireframe
            'terms'    => 'accepted',                   // checkbox wajib
        ]);

        $user = User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'umkm',
        ]);

        Session::put([
            'user_id' => $user->id_user,
            'nama'    => $user->nama,
            'role'    => $user->role,
        ]);

        return redirect()->route('umkm.create')   // lanjut Step 2
            ->with('success', 'Akun dibuat! Lengkapi profil usaha Anda.');
    }

    // ── LOGOUT ─────────────────────────────────────────────
    public function logout()
    {
        Session::flush();
        return redirect('/')->with('success', 'Anda telah logout.');
    }
}