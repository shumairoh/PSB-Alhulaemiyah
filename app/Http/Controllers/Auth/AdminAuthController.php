<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // Menampilkan halaman form login admin
    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    // Memproses data login admin
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Cari admin berdasarkan username di tabel_admin
        $admin = DB::table('tabel_admin')->where('username', $request->username)->first();

        // Cek apakah admin ditemukan dan password-nya cocok
        if ($admin && Hash::check($request->password, $admin->password)) {
            // Simpan session login admin
            session([
                'admin_logged_in' => true,
                'id_admin' => $admin->id_admin,
                'nama_lengkap' => $admin->nama_lengkap,
                'username' => $admin->username,
            ]);

            return redirect()->route('admin.dashboard')->with('success', 'Berhasil login ke panel admin!');
        }

        return back()->withErrors(['username' => 'Username atau password salah!'])->withInput();
    }

    // Dashboard Admin Sementara
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('admin.dashboard');
    }

    // Logout Admin
    public function logout(Request $request)
    {
        session()->forget(['admin_logged_in', 'id_admin', 'nama_lengkap', 'username']);
        return redirect()->route('admin.login')->with('success', 'Berhasil logout.');
    }
}