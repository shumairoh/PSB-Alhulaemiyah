<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login calon santri
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cari data pendaftar berdasarkan username
        $pendaftar = Pendaftar::where('username', $request->username)->first();

        // Cek apakah data ditemukan dan passwordnya cocok
        if ($pendaftar && Hash::check($request->password, $pendaftar->password)) {
            // Simpan sesi login santri
            Session::put('pendaftar_id', $pendaftar->id_pendaftar);
            Session::put('nama_santri', $pendaftar->nama_lengkap);

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['username' => 'Username atau password salah!'])->withInput();
    }

    // Menampilkan Dashboard Calon Santri
    public function dashboard()
    {
        if (!Session::has('pendaftar_id')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $pendaftar = Pendaftar::where('id_pendaftar', Session::get('pendaftar_id'))->first();

        return view('pendaftaran.dashboard', compact('pendaftar'));
    }

    // Proses Upload Berkas oleh Santri
    public function uploadBerkas(Request $request)
    {
        if (!Session::has('pendaftar_id')) {
            return redirect()->route('login');
        }

        $request->validate([
            'berkas_kk' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'berkas_akta' => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $pendaftar = Pendaftar::where('id_pendaftar', Session::get('pendaftar_id'))->first();

        // Upload Kartu Keluarga (KK)
        if ($request->hasFile('berkas_kk')) {
            $fileKK = $request->file('berkas_kk');
            $filenameKK = 'KK_' . time() . '.' . $fileKK->getClientOriginalExtension();
            $fileKK->move(public_path('uploads/berkas'), $filenameKK);
            $pendaftar->berkas_kk = $filenameKK;
        }

        // Upload Akta Kelahiran
        if ($request->hasFile('berkas_akta')) {
            $fileAkta = $request->file('berkas_akta');
            $filenameAkta = 'Akta_' . time() . '.' . $fileAkta->getClientOriginalExtension();
            $fileAkta->move(public_path('uploads/berkas'), $filenameAkta);
            $pendaftar->berkas_akta = $filenameAkta;
        }

        $pendaftar->save();

        return back()->with('success', 'Berkas persyaratan berhasil di-upload!');
    }

    // Logout
    public function logout()
    {
        Session::forget(['pendaftar_id', 'nama_santri']);
        return redirect()->route('login')->with('success', 'Berhasil keluar.');
    }
}