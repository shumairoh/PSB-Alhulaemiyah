<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Calon Santri - Pesantren Al-Hulaemiyah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans py-10">
    @php
        $listPendaftar = isset($pendaftars)
            ? $pendaftars
            : (isset($pendaftar) ? collect([$pendaftar]) : \App\Models\Pendaftar::latest()->get());
    @endphp

    <div class="max-w-4xl mx-auto px-4 space-y-6">
        <div class="bg-white border rounded-2xl p-6 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <span class="text-xs bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-semibold">Portal Calon Santri</span>
                <h1 class="text-xl font-bold text-gray-800 mt-1">Dashboard Berkas, Verifikasi & Daftar Ulang</h1>
                <p class="text-xs text-gray-500 mt-0.5">Pendaftaran awal gratis. Kirim berkas KK & Akta, tunggu verifikasi admin, lalu daftar ulang jika diterima.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ url('/') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold px-4 py-2 rounded-xl transition">Beranda</a>
                <a href="{{ route('pendaftaran.create') }}" class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold px-4 py-2 rounded-xl transition">Formulir Baru</a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @forelse($listPendaftar as $i => $item)
            @php
                $pendaftarId = $item->id ?? $item->getKey() ?? null;
                $statusVerif = $item->status_verifikasi ?? 'menunggu';
                $statusBayar = $item->status_daftar_ulang ?? 'belum_bayar';
                $nominalBayar = (int) ($item->nominal_daftar_ulang ?? 1500000);
            @endphp

            <div class="bg-white border rounded-2xl p-6 shadow-sm space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b pb-3">
                    <div>
                        <h2 class="text-base font-bold text-gray-800">
                            {{ $item->nama_lengkap ?? $item->nama ?? ('Calon Santri #' . ($pendaftarId ?? ($i + 1))) }}
                        </h2>
                        <p class="text-xs text-gray-500">Biaya Pendaftaran Awal: <strong>Gratis</strong></p>
                    </div>

                    @if($statusVerif === 'diterima')
                        <span class="self-start sm:self-center bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1.5 rounded-full">
                            Diterima
                        </span>
                    @elseif($statusVerif === 'ditolak')
                        <span class="self-start sm:self-center bg-red-100 text-red-700 text-xs font-bold px-3 py-1.5 rounded-full">
                            Ditolak
                        </span>
                    @else
                        <span class="self-start sm:self-center bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-full">
                            Menunggu Verifikasi Admin
                        </span>
                    @endif
                </div>

                @if(!empty($item->catatan_verifikasi ?? null))
                    <div class="text-xs bg-gray-50 border rounded-xl p-3 text-gray-700">
                        Catatan Admin: <strong>{{ $item->catatan_verifikasi }}</strong>
                    </div>
                @endif

                <!-- Form Kirim Berkas KK & Akta -->
                <div class="bg-gray-50 border rounded-2xl p-4 space-y-3">
                    <h3 class="text-sm font-bold text-emerald-900">Kirim Berkas Persyaratan (KK & Akta Kelahiran)</h3>
                    @if(!empty($pendaftarId))
                        <form action="{{ route('pendaftaran.berkas.upload', ['id' => $pendaftarId]) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="bg-white border rounded-xl p-3 space-y-1.5">
                                    <label class="block text-xs font-semibold text-gray-700">File Kartu Keluarga (KK)</label>
                                    <input type="file" name="file_kk" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-[11px] text-gray-500">
                                    @if(!empty($item->file_kk ?? null))
                                        <a href="{{ asset('uploads/berkas/' . $item->file_kk) }}" target="_blank" class="inline-block text-[11px] text-emerald-700 font-semibold hover:underline">Lihat KK terunggah</a>
                                    @endif
                                </div>

                                <div class="bg-white border rounded-xl p-3 space-y-1.5">
                                    <label class="block text-xs font-semibold text-gray-700">File Akta Kelahiran</label>
                                    <input type="file" name="file_akta" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-[11px] text-gray-500">
                                    @if(!empty($item->file_akta ?? null))
                                        <a href="{{ asset('uploads/berkas/' . $item->file_akta) }}" target="_blank" class="inline-block text-[11px] text-emerald-700 font-semibold hover:underline">Lihat Akta terunggah</a>
                                    @endif
                                </div>
                            </div>

                            <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                                Kirim Berkas KK & Akta
                            </button>
                        </form>
                    @else
                        <p class="text-xs text-gray-500">Data ID pendaftar belum tersedia untuk unggah berkas.</p>
                    @endif
                </div>

                <!-- Pembayaran Daftar Ulang Masuk Pondok -->
                <div class="border rounded-2xl p-4 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-gray-800">Pembayaran Daftar Ulang Masuk Pondok</h3>
                            <p class="text-xs text-gray-500">Nominal: <strong>Rp {{ number_format($nominalBayar, 0, ',', '.') }}</strong></p>
                        </div>

                        @if($statusBayar === 'lunas')
                            <span class="self-start sm:self-center bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full">
                                Lunas ({{ $item->kode_transaksi_daftar_ulang }})
                            </span>
                        @else
                            <span class="self-start sm:self-center bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">
                                Belum Bayar
                            </span>
                        @endif
                    </div>

                    @if($statusBayar === 'lunas')
                        <div class="text-xs text-emerald-900 bg-emerald-50 border border-emerald-200 p-3 rounded-xl">
                            Lunas via <strong>{{ $item->metode_bayar_daftar_ulang ?? 'Sandbox' }}</strong> pada <strong>{{ $item->tanggal_bayar_daftar_ulang ?? '-' }}</strong>.
                        </div>
                    @elseif($statusVerif === 'diterima' && !empty($pendaftarId))
                        <form action="{{ route('pendaftaran.daftar-ulang.bayar', ['id' => $pendaftarId]) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                            @csrf
                            <select name="metode_pembayaran" class="flex-1 border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white">
                                <option value="QRIS Sandbox">QRIS (Simulasi Sandbox)</option>
                                <option value="Transfer Bank / VA Sandbox">Transfer Bank / VA (Simulasi Sandbox)</option>
                                <option value="E-Wallet Sandbox">E-Wallet (Simulasi Sandbox)</option>
                            </select>
                            <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-gray-900 text-xs font-bold px-4 py-2 rounded-xl transition">
                                Bayar Daftar Ulang
                            </button>
                        </form>
                    @else
                        <p class="text-xs text-gray-500 bg-gray-50 border rounded-xl p-3">
                            Tombol daftar ulang akan terbuka setelah status berkas/pendaftaran dinyatakan <strong>Diterima</strong> oleh admin.
                        </p>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white border rounded-2xl p-6 text-center text-xs text-gray-500">
                Belum ada data pendaftar. Silakan isi formulir pendaftaran terlebih dahulu.
            </div>
        @endforelse
    </div>
</body>
</html>