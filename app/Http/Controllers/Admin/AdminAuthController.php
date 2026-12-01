<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    // Menampilkan halaman login admin
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Proses login admin
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cek kredensial admin
        if ($request->username == 'admin' && $request->password == 'hulaemiyah123') {
            Session::put('admin_logged', true);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['username' => 'Username atau password admin salah!'])->withInput();
    }

    // Logout admin
    public function logout()
    {
        Session::forget('admin_logged');
        return redirect()->route('admin.login')->with('success', 'Berhasil keluar dari panel admin.');
    }
}