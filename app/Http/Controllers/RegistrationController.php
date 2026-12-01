<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('pendaftaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'lembaga' => 'required|string',
            'tingkatan' => 'required|string',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'email' => 'nullable|email|max:255',
            'no_whatsapp' => 'required|string|max:15',
            'no_telp_ibu' => 'nullable|string|max:15',
            'username' => 'required|string|max:50|unique:tabel_pendaftar,username',
            'password' => 'required|string|min:6',
        ]);

        $noPendaftaran = 'PSB-' . date('Y') . mt_rand(1000, 9999);

        Pendaftar::create([
            'nomor_pendaftaran' => $noPendaftaran,
            'lembaga' => $request->lembaga,
            'tingkatan' => $request->tingkatan,
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'email' => $request->email,
            'no_whatsapp' => $request->no_whatsapp,
            'no_telp_ibu' => $request->no_telp_ibu,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('pendaftaran.create')
            ->with('success', 'Pendaftaran berhasil! Nomor Pendaftaran Anda: ' . $noPendaftaran);
    }
}