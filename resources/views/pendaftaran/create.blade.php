<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Santri Baru - Pesantren Al-Hulaemiyah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans py-10">

    <div class="max-w-3xl mx-auto px-4">
        <div class="mb-6 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-sm font-semibold text-emerald-800 hover:underline">&larr; Kembali ke Beranda</a>
            <span class="text-xs bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-medium">Tahun Ajaran 2026/2027</span>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border p-6 md:p-10">
            <div class="text-center mb-8">
                <div class="bg-emerald-700 text-white font-bold w-12 h-12 mx-auto flex items-center justify-center rounded-xl mb-3 text-lg">PA</div>
                <h1 class="text-2xl font-bold text-gray-800">Formulir Pendaftaran Santri Baru</h1>
                <p class="text-gray-500 text-sm mt-1">Pesantren Al-Hulaemiyah</p>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm">
                    <strong>Mohon periksa kembali!</strong> Ada data yang belum sesuai.
                    <ul class="list-disc list-inside mt-1 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pendaftaran.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Pilihan Lembaga & Tingkatan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Lembaga Sekolah</label>
                        <select name="lembaga" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-emerald-600">
                            <option value="">-- Pilih Lembaga --</option>
                            <option value="Mts Al-Hulaemiyah">MTs Al-Hulaemiyah</option>
                            <option value="MA Al-Hulaemiyah">MA Al-Hulaemiyah</option>
                            <option value="Pontren Al-Hulaemiyah">Pondok Pesantren</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tingkatan</label>
                        <select name="tingkatan" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-emerald-600">
                            <option value="">-- Pilih Tingkatan --</option>
                            <option value="Reguler">Reguler</option>
                            <option value="Khusus / Unggulan">Khusus / Unggulan</option>
                        </select>
                    </div>
                </div>

                <!-- Data Calon Santri -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Calon Santri Sesuai Akta Kelahiran</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm bg-white focus:ring-2 focus:ring-emerald-600">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Email Aktif</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Telepon Aktif (Support WA)</label>
                        <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}" placeholder="08xxxxxxxxxx" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600">
                    </div>
                </div>

                <!-- Akun Login -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" placeholder="Buat username akun" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600">
                    </div>
                </div>
                <p class="text-xs text-amber-600 italic">*Mohon untuk dicatat dan disimpan username dan password akun pendaftaran masing-masing.</p>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3 px-6 rounded-xl transition shadow text-sm">
                        Kirim Pendaftaran Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>