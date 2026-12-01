<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Website - Admin PSB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .logo-fixed-circle {
            width: 96px;
            height: 96px;
            border-radius: 9999px;
            overflow: hidden;
            position: relative;
            background: #ffffff;
            border: 2px solid #059669;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            cursor: grab;
            touch-action: none;
            user-select: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-fixed-circle:active {
            cursor: grabbing;
        }
        .logo-inner-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform-origin: center center;
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans py-10">
    @php
        $cfg = $settings instanceof \Illuminate\Support\Collection ? $settings->toArray() : (array) ($settings ?? []);

        $defaultHeroJudul = 'Membentuk Generasi Berilmu, Berakhlak, dan Mandiri';
        $defaultHeroSubjudul = 'Pesantren Al-Hulaemiyah mendidik santri mendalami ilmu agama dan teknologi.';

        $defaultVisi = 'Menjadi lembaga pendidikan Islam yang unggul dalam pembentukan generasi berakhlak mulia, cerdas, dan mandiri.';
        $defaultMisi = 'Menyelenggarakan pendidikan agama dan umum yang terpadu, menanamkan nilai-nilai keislaman secara mendalam, serta membekali keterampilan teknologi.';
        $defaultMotto = 'Berbudi Tinggi, Berbadan Sehat, Berpengetahuan Luas, dan Berpikiran Bebas.';
        $defaultPancaJiwa = "Jiwa Keikhlasan\nJiwa Kesederhanaan\nJiwa Berdikari (Mandiri)\nJiwa Ukhuwah Islamiyah\nJiwa Bebas";

        $defaultProfilRows = [
            [
                'label' => 'Visi Pesantren',
                'content' => array_key_exists('profil_visi', $cfg) ? $cfg['profil_visi'] : $defaultVisi,
            ],
            [
                'label' => 'Misi Pesantren',
                'content' => array_key_exists('profil_misi', $cfg) ? $cfg['profil_misi'] : $defaultMisi,
            ],
            [
                'label' => 'Motto Pesantren',
                'content' => array_key_exists('profil_motto', $cfg) ? $cfg['profil_motto'] : $defaultMotto,
            ],
            [
                'label' => 'Panca Jiwa Pondok',
                'content' => array_key_exists('profil_panca_jiwa', $cfg) ? $cfg['profil_panca_jiwa'] : $defaultPancaJiwa,
            ],
        ];

        $decodedProfil = json_decode($cfg['profil_items_json'] ?? '', true);
        $profilRows = is_array($decodedProfil) && count($decodedProfil) > 0 ? $decodedProfil : $defaultProfilRows;

        $showHeaderBtn = ($cfg['tampil_tombol_daftar_header'] ?? '1') === '1';
        $showHeroBtn = ($cfg['tampil_tombol_daftar_hero'] ?? '1') === '1';

        $decodedBtns = json_decode($cfg['custom_buttons_json'] ?? '[]', true);
        $customButtons = is_array($decodedBtns) ? $decodedBtns : [];

        $defaultPsbTabs = [
            [
                'title' => 'Alur Pendaftaran',
                'heading' => 'Alur Pendaftaran',
                'body' => "1. Mengisi formulir pendaftaran online di website ini.\n2. Melakukan pembayaran biaya pendaftaran administrasi.\n3. Mengunggah berkas persyaratan (Ijazah, KK, Akta).\n4. Menunggu jadwal seleksi dan pengumuman hasil kelulusan.",
            ],
            [
                'title' => 'Persyaratan Berkas',
                'heading' => 'Persyaratan Berkas',
                'body' => "Scan / Foto Ijazah atau SKL terakhir\nScan Kartu Keluarga (KK)\nScan Akta Kelahiran\nPas foto terbaru dengan latar belakang merah",
            ],
            [
                'title' => 'Biaya Pendaftaran',
                'heading' => 'Biaya Pendaftaran',
                'body' => 'Biaya pendaftaran administrasi gelombang pertama adalah sebesar Rp 250.000 yang dapat ditransfer melalui rekening resmi pesantren.',
            ],
        ];

        $decodedTabs = json_decode($cfg['psb_tabs_json'] ?? '', true);
        $psbTabs = is_array($decodedTabs) && count($decodedTabs) > 0 ? $decodedTabs : $defaultPsbTabs;

        $defaultLangkah = [
            [
                'no' => '01',
                'judul' => 'Daftar Akun Santri',
                'deskripsi' => 'Daftarkan akun calon santri dengan data dasar, nomor WhatsApp aktif, dan kata sandi.',
            ],
            [
                'no' => '02',
                'judul' => 'Isi Formulir PSB',
                'deskripsi' => 'Lengkapi biodata calon santri, asal sekolah, alamat, serta data orang tua atau wali.',
            ],
            [
                'no' => '03',
                'judul' => 'Unggah Berkas',
                'deskripsi' => 'Upload scan atau foto Ijazah/SKL, Kartu Keluarga, Akta Kelahiran, dan pas foto.',
            ],
            [
                'no' => '04',
                'judul' => 'Pantau Status Seleksi',
                'deskripsi' => 'Pantau verifikasi panitia, jadwal seleksi, dan pengumuman hasil penerimaan santri.',
            ],
        ];

        $decodedLangkah = json_decode($cfg['langkah_psb_json'] ?? '', true);
        $langkahRows = is_array($decodedLangkah) && count($decodedLangkah) > 0 ? $decodedLangkah : $defaultLangkah;
    @endphp

    <div class="max-w-3xl mx-auto px-4 space-y-6">

        <!-- Navigasi Admin -->
        <div class="bg-white rounded-2xl shadow-sm border p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <span class="text-xs bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-medium">Panel Admin</span>
                <h1 class="text-xl font-bold text-gray-800 mt-1">Pengaturan Tampilan & Sistem</h1>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold px-4 py-2 rounded-xl transition">Kembali ke Data Pendaftar</a>
                <a href="{{ route('admin.logout') }}" class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-4 py-2 rounded-xl transition">Keluar</a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form Pengaturan -->
        <div class="bg-white rounded-2xl shadow-sm border p-6 md:p-8">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <input type="hidden" name="logo_skala" id="logo_skala" value="{{ $cfg['logo_skala'] ?? 1 }}">
                <input type="hidden" name="logo_geser_x" id="logo_geser_x" value="{{ $cfg['logo_geser_x'] ?? 0 }}">
                <input type="hidden" name="logo_geser_y" id="logo_geser_y" value="{{ $cfg['logo_geser_y'] ?? 0 }}">

                <!-- Logo Bulat -->
                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-emerald-900 border-b pb-2">Logo Bulat Pesantren (Lingkaran Tetap, Foto Bisa Diperbesar/Diperkecil & Digeser)</h3>

                    <div class="flex flex-col sm:flex-row sm:items-start gap-6 pt-1">
                        <div class="shrink-0 flex flex-col items-center gap-2">
                            <div id="logoFixedCircle" class="logo-fixed-circle" title="Tarik foto di dalam lingkaran untuk menggeser posisi">
                                @if(!empty($cfg['logo'] ?? null))
                                    <img id="logoPreview" src="{{ asset('uploads/settings/' . $cfg['logo']) }}" alt="Logo Pesantren" class="logo-inner-photo">
                                @else
                                    <img id="logoPreview" src="" alt="Preview Logo" class="hidden logo-inner-photo">
                                    <div id="logoPlaceholder" class="logo-inner-photo bg-emerald-700 text-white font-bold flex items-center justify-center text-base">PA</div>
                                @endif
                            </div>
                            <span class="text-[11px] text-gray-500">Tarik foto untuk geser</span>
                        </div>

                        <div class="flex-1 space-y-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih / Ganti Foto Logo</label>
                                <input type="file" id="logoInput" name="logo" accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                            </div>

                            <div>
                                <div class="flex justify-between items-center text-xs font-semibold text-gray-700 mb-1">
                                    <span>Perbesar / Perkecil Foto di Dalam Lingkaran</span>
                                    <span id="zoomLabel" class="text-emerald-700 font-bold">{{ $cfg['logo_skala'] ?? 1 }}x</span>
                                </div>
                                <input type="range" id="zoomRange" min="0.5" max="2.5" step="0.05" value="{{ $cfg['logo_skala'] ?? 1 }}" class="w-full accent-emerald-700 cursor-pointer">
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <span id="posLabel" class="text-[11px] text-gray-500">Posisi: X {{ $cfg['logo_geser_x'] ?? 0 }}%, Y {{ $cfg['logo_geser_y'] ?? 0 }}%</span>
                                <button type="button" id="resetPhotoBtn" class="text-xs font-semibold text-emerald-700 hover:underline">Reset Posisi & Ukuran Foto</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Teks & 3 Foto Kegiatan Hero Banner -->
                <div class="space-y-4">
                    <div class="border-b pb-2">
                        <h3 class="text-sm font-bold text-emerald-900">Hero Banner Utama & 3 Foto Kegiatan (Berganti Otomatis Tiap 15 Detik)</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Atur judul banner, deskripsi singkat, serta unggah hingga 3 foto kegiatan pesantren.</p>
                    </div>

                    <div class="space-y-3 bg-gray-50 p-4 rounded-2xl border">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Utama Banner</label>
                            <input type="text" name="hero_judul" value="{{ array_key_exists('hero_judul', $cfg) ? $cfg['hero_judul'] : $defaultHeroJudul }}" class="w-full border border-gray-300 rounded-xl px-3.5 py-2 text-xs bg-white focus:ring-2 focus:ring-emerald-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Singkat Banner</label>
                            <input type="text" name="hero_subjudul" value="{{ array_key_exists('hero_subjudul', $cfg) ? $cfg['hero_subjudul'] : $defaultHeroSubjudul }}" class="w-full border border-gray-300 rounded-xl px-3.5 py-2 text-xs bg-white focus:ring-2 focus:ring-emerald-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="border rounded-2xl p-3 bg-gray-50 space-y-2">
                            <span class="text-xs font-bold text-gray-800 block">Foto Kegiatan 1</span>
                            @if(!empty($cfg['hero_foto_1'] ?? null))
                                <img src="{{ asset('uploads/settings/' . $cfg['hero_foto_1']) }}" alt="Foto Kegiatan 1" class="w-full h-28 object-cover rounded-xl border bg-white">
                            @else
                                <div class="w-full h-28 rounded-xl border border-dashed bg-white flex items-center justify-center text-[11px] text-gray-400">Belum diunggah</div>
                            @endif
                            <input type="file" name="hero_foto_1" accept="image/*" class="w-full text-[11px] text-gray-500 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        </div>

                        <div class="border rounded-2xl p-3 bg-gray-50 space-y-2">
                            <span class="text-xs font-bold text-gray-800 block">Foto Kegiatan 2</span>
                            @if(!empty($cfg['hero_foto_2'] ?? null))
                                <img src="{{ asset('uploads/settings/' . $cfg['hero_foto_2']) }}" alt="Foto Kegiatan 2" class="w-full h-28 object-cover rounded-xl border bg-white">
                            @else
                                <div class="w-full h-28 rounded-xl border border-dashed bg-white flex items-center justify-center text-[11px] text-gray-400">Belum diunggah</div>
                            @endif
                            <input type="file" name="hero_foto_2" accept="image/*" class="w-full text-[11px] text-gray-500 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        </div>

                        <div class="border rounded-2xl p-3 bg-gray-50 space-y-2">
                            <span class="text-xs font-bold text-gray-800 block">Foto Kegiatan 3</span>
                            @if(!empty($cfg['hero_foto_3'] ?? null))
                                <img src="{{ asset('uploads/settings/' . $cfg['hero_foto_3']) }}" alt="Foto Kegiatan 3" class="w-full h-28 object-cover rounded-xl border bg-white">
                            @else
                                <div class="w-full h-28 rounded-xl border border-dashed bg-white flex items-center justify-center text-[11px] text-gray-400">Belum diunggah</div>
                            @endif
                            <input type="file" name="hero_foto_3" accept="image/*" class="w-full text-[11px] text-gray-500 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        </div>
                    </div>
                </div>

                <!-- Edit 4 Langkah Alur Pendaftaran -->
                <div class="space-y-4">
                    <div class="border-b pb-2">
                        <h3 class="text-sm font-bold text-emerald-900">4 Langkah Mudah Menjadi Santri</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Sesuaikan judul dan keterangan singkat tiap langkah alur pendaftaran di beranda.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($langkahRows as $step)
                            <div class="bg-gray-50 border rounded-2xl p-3.5 space-y-2">
                                <div class="flex items-center gap-2">
                                    <input type="text" name="langkah_no[]" value="{{ $step['no'] ?? '' }}" class="w-14 border border-gray-300 rounded-xl px-2.5 py-1.5 text-xs font-bold text-emerald-800 bg-white text-center">
                                    <input type="text" name="langkah_judul[]" value="{{ $step['judul'] ?? '' }}" placeholder="Judul Langkah" class="flex-1 border border-gray-300 rounded-xl px-3 py-1.5 text-xs font-semibold bg-white">
                                </div>
                                <textarea name="langkah_deskripsi[]" rows="2" placeholder="Keterangan langkah" class="w-full border border-gray-300 rounded-xl px-3 py-1.5 text-xs bg-white">{{ $step['deskripsi'] ?? '' }}</textarea>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kelola Tombol di Landing Page (Tambah / Hapus Saat Demo) -->
                <div class="space-y-4">
                    <div class="border-b pb-2 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-emerald-900">Kelola Tombol di Landing Page</h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Tambah atau hapus tombol kustom, atau sembunyikan tombol bawaan tanpa buka kodingan.</p>
                        </div>
                        <button type="button" id="addCustomBtn" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold px-3 py-1.5 rounded-xl transition">
                            + Tambah Tombol
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-6 bg-gray-50 p-3.5 rounded-xl border text-xs font-medium text-gray-700">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="tampil_tombol_daftar_header" value="1" {{ $showHeaderBtn ? 'checked' : '' }} class="rounded accent-emerald-700">
                            <span>Tampilkan tombol "Daftar Sekarang" di Header</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="tampil_tombol_daftar_hero" value="1" {{ $showHeroBtn ? 'checked' : '' }} class="rounded accent-emerald-700">
                            <span>Tampilkan tombol "Daftar Sekarang" di Banner</span>
                        </label>
                    </div>

                    <div id="customButtonsList" class="space-y-2.5">
                        @foreach($customButtons as $btn)
                            <div class="js-btn-row flex flex-col sm:flex-row gap-2 items-stretch sm:items-center bg-gray-50 p-3 rounded-xl border">
                                <input type="text" name="custom_btn_label[]" value="{{ $btn['label'] ?? '' }}" placeholder="Nama Tombol (cth: Cek Status)" class="flex-1 border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white">
                                <input type="text" name="custom_btn_url[]" value="{{ $btn['url'] ?? '#' }}" placeholder="Link Tujuan (cth: #psb-section atau /login)" class="flex-1 border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white">
                                <button type="button" class="js-remove-btn bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-3 py-2 rounded-xl transition">Hapus</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kelola Tombol Tab Pendaftaran Santri Baru (1 Judul + Isi Konten) -->
                <div class="space-y-4">
                    <div class="border-b pb-2 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-emerald-900">Tombol Tab Pendaftaran Santri Baru</h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Ubah judul tab, isi kontennya, tambah tab baru, atau hapus tab yang tidak dipakai.</p>
                        </div>
                        <button type="button" id="addPsbTabBtn" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold px-3 py-1.5 rounded-xl transition">
                            + Tambah Tab PSB
                        </button>
                    </div>

                    <div id="psbTabsList" class="space-y-3">
                        @foreach($psbTabs as $tabItem)
                            <div class="js-psb-tab-row bg-gray-50 p-4 rounded-2xl border space-y-2.5">
                                <div class="flex gap-2 items-center">
                                    <input type="text" name="psb_tab_title[]" value="{{ $tabItem['title'] ?? '' }}" placeholder="Judul Tab (cth: Jadwal Seleksi)" class="flex-1 border border-gray-300 rounded-xl px-3 py-2 text-xs font-semibold bg-white">
                                    <button type="button" class="js-remove-psb-tab bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-3 py-2 rounded-xl transition">Hapus</button>
                                </div>
                                <textarea name="psb_tab_body[]" rows="3" placeholder="Isi konten tab (pisahkan per baris jika ingin tampil per baris)" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white">{{ $tabItem['body'] ?? '' }}</textarea>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Profil Pesantren (Tabel Seragam + Tombol Tambah & Hapus Baris) -->
                <div class="space-y-4">
                    <div class="border-b pb-2 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-emerald-900">Profil Pesantren (Visi, Misi, Motto & Panca Jiwa Pondok)</h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Kelola baris profil pesantren: bisa edit, tambah baris baru, atau hapus baris langsung dari tabel.</p>
                        </div>
                        <button type="button" id="addProfilRowBtn" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold px-3 py-1.5 rounded-xl transition">
                            + Tambah Baris
                        </button>
                    </div>

                    <div class="overflow-x-auto bg-gray-50 rounded-2xl border">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b bg-gray-100/80 text-gray-700 font-semibold">
                                    <th class="py-2.5 px-4 w-48">Komponen Profil</th>
                                    <th class="py-2.5 px-4">Isi Konten</th>
                                    <th class="py-2.5 px-3 w-20 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="profilTableBody" class="divide-y">
                                @foreach($profilRows as $pRow)
                                    <tr class="js-profil-row">
                                        <td class="py-3 px-4 align-top">
                                            <input type="text" name="profil_item_label[]" value="{{ $pRow['label'] ?? '' }}" placeholder="Nama Komponen" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs font-semibold text-gray-800 bg-white focus:ring-2 focus:ring-emerald-600">
                                        </td>
                                        <td class="py-3 px-4">
                                            <textarea name="profil_item_content[]" rows="3" placeholder="Isi konten profil (pisahkan per baris jika perlu)" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white focus:ring-2 focus:ring-emerald-600">{{ $pRow['content'] ?? '' }}</textarea>
                                        </td>
                                        <td class="py-3 px-3 align-top text-center">
                                            <button type="button" class="js-remove-profil-row bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-2.5 py-2 rounded-xl transition">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Kontak, Lokasi Peta & Pengumuman -->
                <div>
                    <h3 class="text-sm font-bold text-emerald-900 border-b pb-2 mb-4">Informasi Kontak, Lokasi Peta & Pengumuman</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Pengumuman Utama di Beranda</label>
                            <input type="text" name="pengumuman_teks" value="{{ $cfg['pengumuman_teks'] ?? '' }}" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600" placeholder="Contoh: Pendaftaran Santri Baru Tahun Ajaran 2026/2027 Resmi Dibuka!">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor WhatsApp Panitia / Helpdesk</label>
                            <input type="text" name="whatsapp_panitia" value="{{ $cfg['whatsapp_panitia'] ?? '' }}" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600" placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Lengkap (Tampil di Bagian Lokasi)</label>
                            <input type="text" name="lokasi_alamat" value="{{ $cfg['lokasi_alamat'] ?? 'Jl. Pesantren Al-Hulaemiyah, Kabupaten Bogor, Jawa Barat.' }}" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600" placeholder="Contoh: Jl. Pesantren Al-Hulaemiyah, Kabupaten Bogor">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Titik / Kata Kunci Peta Google Maps</label>
                            <input type="text" name="lokasi_peta" value="{{ $cfg['lokasi_peta'] ?? 'Bogor' }}" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600" placeholder="Contoh: Bogor atau koordinat -6.597147,106.806039">
                            <p class="text-[11px] text-gray-500 mt-1">Bisa diisi nama tempat, alamat jalan, atau titik koordinat Google Maps.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3 px-6 rounded-xl transition text-sm">
                        Simpan Perubahan Pengaturan
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const circle = document.getElementById('logoFixedCircle');
            const img = document.getElementById('logoPreview');
            const placeholder = document.getElementById('logoPlaceholder');
            const zoomRange = document.getElementById('zoomRange');
            const zoomLabel = document.getElementById('zoomLabel');
            const posLabel = document.getElementById('posLabel');
            const skalaInput = document.getElementById('logo_skala');
            const geserXInput = document.getElementById('logo_geser_x');
            const geserYInput = document.getElementById('logo_geser_y');
            const logoInput = document.getElementById('logoInput');
            const resetBtn = document.getElementById('resetPhotoBtn');

            let scale = parseFloat(skalaInput.value) || 1;
            let tx = parseFloat(geserXInput.value) || 0;
            let ty = parseFloat(geserYInput.value) || 0;

            function renderTransform() {
                scale = Math.max(0.5, Math.min(2.5, Number(scale.toFixed(2))));
                tx = Math.max(-50, Math.min(50, Number(tx.toFixed(1))));
                ty = Math.max(-50, Math.min(50, Number(ty.toFixed(1))));

                const transformVal = 'translate(' + tx + '%, ' + ty + '%) scale(' + scale + ')';
                if (img) img.style.transform = transformVal;
                if (placeholder) placeholder.style.transform = transformVal;

                if (zoomRange) zoomRange.value = scale;
                if (zoomLabel) zoomLabel.textContent = scale + 'x';
                if (posLabel) posLabel.textContent = 'Posisi: X ' + tx + '%, Y ' + ty + '%';

                skalaInput.value = scale;
                geserXInput.value = tx;
                geserYInput.value = ty;
            }

            renderTransform();

            if (zoomRange) {
                zoomRange.addEventListener('input', function () {
                    scale = parseFloat(this.value) || 1;
                    renderTransform();
                });
            }

            let dragging = false;
            let startX = 0;
            let startY = 0;
            let startTx = tx;
            let startTy = ty;

            circle.addEventListener('pointerdown', function (e) {
                e.preventDefault();
                dragging = true;
                startX = e.clientX;
                startY = e.clientY;
                startTx = tx;
                startTy = ty;
                circle.setPointerCapture(e.pointerId);
            });

            circle.addEventListener('pointermove', function (e) {
                if (!dragging) return;
                const rect = circle.getBoundingClientRect();
                const size = rect.width || 96;
                const deltaXPercent = ((e.clientX - startX) / size) * 100;
                const deltaYPercent = ((e.clientY - startY) / size) * 100;

                tx = startTx + deltaXPercent;
                ty = startTy + deltaYPercent;
                renderTransform();
            });

            function endDrag(e) {
                if (!dragging) return;
                dragging = false;
                if (e && e.pointerId && circle.hasPointerCapture(e.pointerId)) {
                    circle.releasePointerCapture(e.pointerId);
                }
            }

            circle.addEventListener('pointerup', endDrag);
            circle.addEventListener('pointercancel', endDrag);

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    scale = 1;
                    tx = 0;
                    ty = 0;
                    renderTransform();
                });
            }

            if (logoInput) {
                logoInput.addEventListener('change', function () {
                    if (!this.files || !this.files[0]) return;
                    const reader = new FileReader();
                    reader.onload = function (event) {
                        if (img) {
                            img.src = event.target.result;
                            img.classList.remove('hidden');
                        }
                        if (placeholder) {
                            placeholder.classList.add('hidden');
                        }
                        renderTransform();
                    };
                    reader.readAsDataURL(this.files[0]);
                });
            }

            const addBtn = document.getElementById('addCustomBtn');
            const listContainer = document.getElementById('customButtonsList');

            function bindRemoveButtons() {
                listContainer.querySelectorAll('.js-remove-btn').forEach(function (btn) {
                    btn.onclick = function () {
                        const row = btn.closest('.js-btn-row');
                        if (row) row.remove();
                    };
                });
            }

            bindRemoveButtons();

            if (addBtn && listContainer) {
                addBtn.addEventListener('click', function () {
                    const row = document.createElement('div');
                    row.className = 'js-btn-row flex flex-col sm:flex-row gap-2 items-stretch sm:items-center bg-gray-50 p-3 rounded-xl border';

                    const labelInput = document.createElement('input');
                    labelInput.type = 'text';
                    labelInput.name = 'custom_btn_label[]';
                    labelInput.placeholder = 'Nama Tombol (cth: Info Seleksi)';
                    labelInput.className = 'flex-1 border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white';

                    const urlInput = document.createElement('input');
                    urlInput.type = 'text';
                    urlInput.name = 'custom_btn_url[]';
                    urlInput.placeholder = 'Link Tujuan (cth: #psb-section atau /login)';
                    urlInput.className = 'flex-1 border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white';

                    const delBtn = document.createElement('button');
                    delBtn.type = 'button';
                    delBtn.textContent = 'Hapus';
                    delBtn.className = 'js-remove-btn bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-3 py-2 rounded-xl transition';

                    row.appendChild(labelInput);
                    row.appendChild(urlInput);
                    row.appendChild(delBtn);
                    listContainer.appendChild(row);

                    bindRemoveButtons();
                });
            }

            const addPsbTabBtn = document.getElementById('addPsbTabBtn');
            const psbTabsList = document.getElementById('psbTabsList');

            function bindRemovePsbTabs() {
                if (!psbTabsList) return;
                psbTabsList.querySelectorAll('.js-remove-psb-tab').forEach(function (btn) {
                    btn.onclick = function () {
                        const row = btn.closest('.js-psb-tab-row');
                        if (row) row.remove();
                    };
                });
            }

            bindRemovePsbTabs();

            if (addPsbTabBtn && psbTabsList) {
                addPsbTabBtn.addEventListener('click', function () {
                    const row = document.createElement('div');
                    row.className = 'js-psb-tab-row bg-gray-50 p-4 rounded-2xl border space-y-2.5';

                    const topRow = document.createElement('div');
                    topRow.className = 'flex gap-2 items-center';

                    const titleInput = document.createElement('input');
                    titleInput.type = 'text';
                    titleInput.name = 'psb_tab_title[]';
                    titleInput.placeholder = 'Judul Tab (cth: Jadwal Seleksi)';
                    titleInput.className = 'flex-1 border border-gray-300 rounded-xl px-3 py-2 text-xs font-semibold bg-white';

                    const delBtn = document.createElement('button');
                    delBtn.type = 'button';
                    delBtn.textContent = 'Hapus';
                    delBtn.className = 'js-remove-psb-tab bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-3 py-2 rounded-xl transition';

                    topRow.appendChild(titleInput);
                    topRow.appendChild(delBtn);

                    const bodyArea = document.createElement('textarea');
                    bodyArea.name = 'psb_tab_body[]';
                    bodyArea.rows = 3;
                    bodyArea.placeholder = 'Isi konten tab (pisahkan per baris jika ingin tampil per baris)';
                    bodyArea.className = 'w-full border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white';

                    row.appendChild(topRow);
                    row.appendChild(bodyArea);
                    psbTabsList.appendChild(row);

                    bindRemovePsbTabs();
                });
            }

            const addProfilRowBtn = document.getElementById('addProfilRowBtn');
            const profilTableBody = document.getElementById('profilTableBody');

            function bindRemoveProfilRows() {
                if (!profilTableBody) return;
                profilTableBody.querySelectorAll('.js-remove-profil-row').forEach(function (btn) {
                    btn.onclick = function () {
                        const row = btn.closest('.js-profil-row');
                        if (row) row.remove();
                    };
                });
            }

            bindRemoveProfilRows();

            if (addProfilRowBtn && profilTableBody) {
                addProfilRowBtn.addEventListener('click', function () {
                    const tr = document.createElement('tr');
                    tr.className = 'js-profil-row';

                    const tdLabel = document.createElement('td');
                    tdLabel.className = 'py-3 px-4 align-top';
                    const labelInput = document.createElement('input');
                    labelInput.type = 'text';
                    labelInput.name = 'profil_item_label[]';
                    labelInput.placeholder = 'Nama Komponen (cth: Ekstrakurikuler)';
                    labelInput.className = 'w-full border border-gray-300 rounded-xl px-3 py-2 text-xs font-semibold text-gray-800 bg-white focus:ring-2 focus:ring-emerald-600';
                    tdLabel.appendChild(labelInput);

                    const tdContent = document.createElement('td');
                    tdContent.className = 'py-3 px-4';
                    const contentArea = document.createElement('textarea');
                    contentArea.name = 'profil_item_content[]';
                    contentArea.rows = 3;
                    contentArea.placeholder = 'Isi konten profil (pisahkan per baris jika perlu)';
                    contentArea.className = 'w-full border border-gray-300 rounded-xl px-3 py-2 text-xs bg-white focus:ring-2 focus:ring-emerald-600';
                    tdContent.appendChild(contentArea);

                    const tdAction = document.createElement('td');
                    tdAction.className = 'py-3 px-3 align-top text-center';
                    const delBtn = document.createElement('button');
                    delBtn.type = 'button';
                    delBtn.textContent = 'Hapus';
                    delBtn.className = 'js-remove-profil-row bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-2.5 py-2 rounded-xl transition';
                    tdAction.appendChild(delBtn);

                    tr.appendChild(tdLabel);
                    tr.appendChild(tdContent);
                    tr.appendChild(tdAction);
                    profilTableBody.appendChild(tr);

                    bindRemoveProfilRows();
                });
            }
        });
    </script>
</body>
</html>