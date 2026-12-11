<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('dashboard');
        }

        return view('login-admin');
    }

    // Memproses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah!',
            ])->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        session([
            'admin_logged_in' => true,
            'admin_id' => $admin->id,
            'admin_nama' => $admin->nama,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Berhasil login sebagai Admin!');
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_logged_in',
            'admin_id',
            'admin_nama',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard')
            ->with('success', 'Berhasil logout!');
    }
}
