<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PSB Pesantren Al-Hulaemiyah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans py-10">
    <div class="max-w-6xl mx-auto px-4 space-y-6">
        <div class="bg-white border rounded-2xl p-6 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <span class="text-xs bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-semibold">Panel Admin</span>
                <h1 class="text-xl font-bold text-gray-800 mt-1">Verifikasi Berkas, Kelulusan & Daftar Ulang</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.settings') }}" class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold px-4 py-2 rounded-xl transition">Pengaturan Website</a>
                <a href="{{ url('/') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold px-4 py-2 rounded-xl transition">Lihat Beranda</a>
                <a href="{{ route('admin.logout') }}" class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-4 py-2 rounded-xl transition">Keluar</a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white border rounded-2xl shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b bg-gray-50 text-gray-700 font-bold">
                        <th class="py-3 px-4">#</th>
                        <th class="py-3 px-4">Nama Calon Santri</th>
                        <th class="py-3 px-4">Berkas (KK & Akta)</th>
                        <th class="py-3 px-4">Status Verifikasi</th>
                        <th class="py-3 px-4">Daftar Ulang</th>
                        <th class="py-3 px-4">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($pendaftars as $i => $pendaftar)
                        @php
                            $pendaftarId = $pendaftar->id ?? $pendaftar->getKey();
                            $statusVerif = $pendaftar->status_verifikasi ?? 'menunggu';
                            $lunas = ($pendaftar->status_daftar_ulang ?? 'belum_bayar') === 'lunas';
                        @endphp
                        <tr class="hover:bg-gray-50/70 align-top">
                            <td class="py-3 px-4">{{ $i + 1 }}</td>
                            <td class="py-3 px-4 font-semibold text-gray-800">
                                {{ $pendaftar->nama_lengkap ?? $pendaftar->nama ?? ('Pendaftar #' . ($pendaftarId ?? ($i + 1))) }}
                            </td>
                            <td class="py-3 px-4 space-y-1">
                                <div>
                                    @if(!empty($pendaftar->file_kk ?? null))
                                        <a href="{{ asset('uploads/berkas/' . $pendaftar->file_kk) }}" target="_blank" class="text-emerald-700 font-semibold hover:underline">KK</a>
                                    @else
                                        <span class="text-gray-400">KK belum ada</span>
                                    @endif
                                </div>
                                <div>
                                    @if(!empty($pendaftar->file_akta ?? null))
                                        <a href="{{ asset('uploads/berkas/' . $pendaftar->file_akta) }}" target="_blank" class="text-emerald-700 font-semibold hover:underline">Akta</a>
                                    @else
                                        <span class="text-gray-400">Akta belum ada</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                @if($statusVerif === 'diterima')
                                    <span class="bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2.5 py-1 rounded-full">
                                        Diterima
                                    </span>
                                @elseif($statusVerif === 'ditolak')
                                    <span class="bg-red-100 text-red-700 text-[11px] font-bold px-2.5 py-1 rounded-full">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="bg-amber-100 text-amber-800 text-[11px] font-bold px-2.5 py-1 rounded-full">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($lunas)
                                    <span class="bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2.5 py-1 rounded-full">
                                        Lunas
                                    </span>
                                    <div class="text-[11px] text-gray-500 mt-1 font-mono">{{ $pendaftar->kode_transaksi_daftar_ulang ?? '-' }}</div>
                                @else
                                    <span class="bg-gray-100 text-gray-600 text-[11px] font-semibold px-2.5 py-1 rounded-full">
                                        Belum Bayar
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if(!empty($pendaftarId))
                                    <div class="flex flex-wrap gap-1.5">
                                        <form action="{{ route('admin.pendaftar.verifikasi', ['id' => $pendaftarId]) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status_verifikasi" value="diterima">
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg transition">
                                                Terima
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.pendaftar.verifikasi', ['id' => $pendaftarId]) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status_verifikasi" value="ditolak">
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg transition">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-[11px]">ID tidak tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-gray-500">Belum ada data pendaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>