<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSB Pesantren Al-Hulaemiyah</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js untuk sistem Tab interaktif -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 font-sans scroll-smooth">
    @php
        $cfg = $settings instanceof \Illuminate\Support\Collection ? $settings->toArray() : (array) ($settings ?? []);

        $defaultHeroJudul = 'Membentuk Generasi Berilmu, Berakhlak, dan Mandiri';
        $defaultHeroSubjudul = 'Pesantren Al-Hulaemiyah mendidik santri mendalami ilmu agama dan teknologi.';
        $heroJudul = array_key_exists('hero_judul', $cfg) && trim((string) $cfg['hero_judul']) !== '' ? $cfg['hero_judul'] : $defaultHeroJudul;
        $heroSubjudul = array_key_exists('hero_subjudul', $cfg) && trim((string) $cfg['hero_subjudul']) !== '' ? $cfg['hero_subjudul'] : $defaultHeroSubjudul;

        $fallbackSlides = [
            'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1200&q=80',
        ];
        $heroSlides = [];
        foreach (['hero_foto_1', 'hero_foto_2', 'hero_foto_3'] as $idx => $key) {
            if (!empty($cfg[$key] ?? null)) {
                $heroSlides[] = asset('uploads/settings/' . $cfg[$key]);
            } else {
                $heroSlides[] = $fallbackSlides[$idx];
            }
        }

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
        $rawProfilRows = is_array($decodedProfil) && count($decodedProfil) > 0 ? $decodedProfil : $defaultProfilRows;

        $profilSections = [];
        foreach ($rawProfilRows as $pIdx => $pItem) {
            $lines = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($pItem['content'] ?? ''))),
                fn ($line) => $line !== ''
            ));
            $profilSections[] = [
                'key' => 'profil_' . $pIdx . '_' . substr(md5((string) ($pItem['label'] ?? '') . '_' . $pIdx), 0, 6),
                'label' => $pItem['label'] ?? ('Profil ' . ($pIdx + 1)),
                'lines' => $lines,
            ];
        }
        $firstProfilKey = $profilSections[0]['key'] ?? 'profil_0';

        $showHeaderBtn = ($cfg['tampil_tombol_daftar_header'] ?? '1') === '1';
        $showHeroBtn = ($cfg['tampil_tombol_daftar_hero'] ?? '1') === '1';
        $showLoginBtn = ($cfg['tampil_tombol_masuk_akun'] ?? '1') === '1';

        $decodedBtns = json_decode($cfg['custom_buttons_json'] ?? '[]', true);
        $customButtons = is_array($decodedBtns) ? $decodedBtns : [];

        $defaultPsbTabs = [
            [
                'key' => 'alur',
                'title' => 'Alur Pendaftaran',
                'heading' => 'Alur Pendaftaran Online',
                'body' => "1. Mengisi formulir pendaftaran online di website ini.\n2. Melakukan pembayaran biaya pendaftaran administrasi.\n3. Mengunggah berkas persyaratan (Ijazah, KK, Akta).\n4. Menunggu jadwal seleksi dan pengumuman hasil kelulusan.",
            ],
            [
                'key' => 'persyaratan',
                'title' => 'Persyaratan Berkas',
                'heading' => 'Persyaratan Berkas',
                'body' => "Scan / Foto Ijazah atau SKL terakhir\nScan Kartu Keluarga (KK)\nScan Akta Kelahiran\nPas foto terbaru dengan latar belakang merah",
            ],
            [
                'key' => 'biaya',
                'title' => 'Biaya Pendaftaran',
                'heading' => 'Biaya Pendaftaran',
                'body' => 'Biaya pendaftaran administrasi gelombang pertama adalah sebesar Rp 250.000 yang dapat ditransfer melalui rekening resmi pesantren.',
            ],
        ];

        $decodedTabs = json_decode($cfg['psb_tabs_json'] ?? '', true);
        $rawPsbTabs = is_array($decodedTabs) && count($decodedTabs) > 0 ? $decodedTabs : $defaultPsbTabs;
        $psbTabs = [];
        foreach ($rawPsbTabs as $idx => $t) {
            $lines = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($t['body'] ?? ''))),
                fn ($line) => $line !== ''
            ));
            $psbTabs[] = [
                'key' => $t['key'] ?? ('psb_tab_' . $idx),
                'title' => $t['title'] ?? ('Tab ' . ($idx + 1)),
                'heading' => $t['heading'] ?? ($t['title'] ?? ('Tab ' . ($idx + 1))),
                'lines' => $lines,
            ];
        }
        $firstPsbKey = $psbTabs[0]['key'] ?? 'alur';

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
        $langkahPsb = is_array($decodedLangkah) && count($decodedLangkah) > 0 ? $decodedLangkah : $defaultLangkah;

        $alamatTeks = !empty(trim((string) ($cfg['lokasi_alamat'] ?? '')))
            ? trim((string) $cfg['lokasi_alamat'])
            : 'Jl. Pesantren Al-Hulaemiyah, Kabupaten Bogor, Jawa Barat.';

        $petaQuery = !empty(trim((string) ($cfg['lokasi_peta'] ?? '')))
            ? trim((string) $cfg['lokasi_peta'])
            : $alamatTeks;

        $mapEmbedUrl = 'https://maps.google.com/maps?q=' . urlencode($petaQuery) . '&t=&z=14&ie=UTF8&iwloc=&output=embed';
    @endphp

    <!-- Top Bar Kontak Profesional -->
    <div class="bg-emerald-900 text-emerald-100 text-xs md:text-sm py-2.5 px-4 hidden md:block">
        <div class="max-w-7xl mx-auto flex justify-center items-center space-x-8 font-medium">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                WhatsApp: <strong>{{ !empty($cfg['whatsapp_panitia'] ?? null) ? $cfg['whatsapp_panitia'] : '0812-3456-7890' }}</strong>
            </span>
            <span class="text-emerald-500">|</span>
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                Telepon: <strong>(021) 1234567</strong>
            </span>
            <span class="text-emerald-500">|</span>
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Email: <strong>info@alhulaemiyah.sch.id</strong>
            </span>
        </div>
    </div>

    <!-- Header / Navbar Utama -->
    <header class="bg-white shadow-sm border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center gap-3">
            <div class="flex items-center space-x-3">
                @if(!empty($cfg['logo'] ?? null))
                    <div class="w-12 h-12 rounded-full overflow-hidden border bg-white shrink-0 flex items-center justify-center">
                        <img
                            src="{{ asset('uploads/settings/' . $cfg['logo']) }}"
                            alt="Logo Pesantren Al-Hulaemiyah"
                            data-logo-scale="{{ $cfg['logo_skala'] ?? 1 }}"
                            data-logo-x="{{ $cfg['logo_geser_x'] ?? 0 }}"
                            data-logo-y="{{ $cfg['logo_geser_y'] ?? 0 }}"
                            class="js-brand-photo w-full h-full object-cover"
                        >
                    </div>
                @else
                    <div class="w-12 h-12 rounded-full overflow-hidden bg-emerald-700 text-white font-bold shrink-0 flex items-center justify-center text-sm">
                        PA
                    </div>
                @endif
                <div>
                    <h1 class="font-bold text-gray-800 text-base md:text-lg">Pesantren Al-Hulaemiyah</h1>
                    <p class="text-xs text-gray-500">Sistem Informasi Penerimaan Santri Baru</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @foreach($customButtons as $btn)
                    <a href="{{ $btn['url'] ?? '#' }}" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-900 border border-emerald-200 text-xs md:text-sm font-bold px-4 py-2.5 rounded-xl transition">
                        {{ $btn['label'] ?? 'Tombol' }}
                    </a>
                @endforeach

                @if($showLoginBtn)
                    <a href="{{ route('login') }}" class="bg-white hover:bg-emerald-50 text-emerald-800 border border-emerald-300 text-xs md:text-sm font-bold px-4 py-2.5 rounded-xl transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        Masuk Akun
                    </a>
                @endif

                @if($showHeaderBtn)
                    <a href="{{ route('pendaftaran.create') }}" class="bg-amber-500 hover:bg-amber-400 text-gray-900 text-xs md:text-sm font-bold px-5 py-2.5 rounded-xl transition shadow flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Daftar Sekarang
                    </a>
                @endif
            </div>
        </div>

        <!-- Menu Navigasi Utama (Ikon Profesional SVG) -->
        <div class="bg-emerald-800 text-white border-t border-emerald-700">
            <div class="max-w-7xl mx-auto px-4 flex space-x-2 md:space-x-4 overflow-x-auto py-2.5 text-xs md:text-sm font-medium">
                <a href="#" class="px-3.5 py-1.5 rounded-lg bg-emerald-900 text-white transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Beranda
                </a>
                <a href="#profil-section" class="px-3.5 py-1.5 rounded-lg hover:bg-emerald-700 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    Tentang Kami
                </a>
                <a href="#psb-section" class="px-3.5 py-1.5 rounded-lg hover:bg-emerald-700 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Pendaftaran Santri Baru
                </a>
                <a href="#hubungi-kami" class="px-3.5 py-1.5 rounded-lg hover:bg-emerald-700 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </header>

    @if(!empty($cfg['pengumuman_teks'] ?? null))
        <div class="max-w-7xl mx-auto px-4 pt-5">
            <div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-xl text-xs md:text-sm font-medium shadow-sm">
                {{ $cfg['pengumuman_teks'] }}
            </div>
        </div>
    @endif

    <!-- Hero Banner Utama (Slideshow 3 Foto Kegiatan Tiap 15 Detik) -->
    <section class="max-w-7xl mx-auto px-4 py-6">
        <div class="relative rounded-2xl overflow-hidden shadow-xl h-[400px] md:h-[480px] flex items-center bg-gray-900">
            @foreach($heroSlides as $i => $slideUrl)
                <div
                    class="js-hero-slide absolute inset-0 bg-cover bg-center transition-opacity duration-700 {{ $i === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
                    data-hero-src="{{ $slideUrl }}"
                ></div>
            @endforeach

            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/45 to-black/30"></div>

            <div class="relative z-10 px-8 md:px-16 text-white max-w-2xl">
                <h2 class="text-2xl md:text-4xl font-bold mb-3 leading-tight">{{ $heroJudul }}</h2>
                <p class="text-gray-200 text-sm md:text-base mb-6">{{ $heroSubjudul }}</p>
                <div class="flex flex-wrap items-center gap-3">
                    @if($showHeroBtn)
                        <a href="#psb-section" class="bg-amber-500 text-gray-900 font-bold px-5 py-2.5 rounded-xl hover:bg-amber-400 transition shadow text-sm">Daftar Sekarang</a>
                    @endif
                    @if($showLoginBtn)
                        <a href="{{ route('login') }}" class="bg-white/15 hover:bg-white/25 backdrop-blur text-white border border-white/30 font-semibold px-4 py-2.5 rounded-xl transition text-sm">
                            Masuk Akun
                        </a>
                    @endif
                    @foreach($customButtons as $btn)
                        <a href="{{ $btn['url'] ?? '#' }}" class="bg-white/15 hover:bg-white/25 backdrop-blur text-white border border-white/30 font-semibold px-4 py-2.5 rounded-xl transition text-sm">
                            {{ $btn['label'] ?? 'Tombol' }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Indikator Slide (1, 2, 3) -->
            <div class="absolute bottom-4 right-6 z-10 flex items-center gap-2">
                @foreach($heroSlides as $i => $slideUrl)
                    <button
                        type="button"
                        data-slide-index="{{ $i }}"
                        aria-label="Foto Kegiatan {{ $i + 1 }}"
                        class="js-hero-dot w-2.5 h-2.5 rounded-full transition {{ $i === 0 ? 'bg-amber-400 scale-125' : 'bg-white/60 hover:bg-white' }}"
                    ></button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Bagian 4 Langkah Alur Pendaftaran -->
    <section class="max-w-7xl mx-auto px-4 py-6">
        <div class="bg-white border rounded-2xl shadow-sm p-6 md:p-8">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">
                    Alur Pendaftaran
                </span>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mt-3">
                    4 Langkah Mudah Menjadi Santri
                </h2>
                <p class="text-xs md:text-sm text-gray-500 mt-1.5">
                    Proses pendaftaran santri baru Pesantren Al-Hulaemiyah secara terstruktur dan mudah diikuti.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($langkahPsb as $step)
                    <div class="relative bg-gray-50 hover:bg-emerald-50/40 border rounded-2xl p-5 transition overflow-hidden">
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 font-bold text-xs flex items-center justify-center">
                                {{ $step['no'] ?? '' }}
                            </span>
                            <span class="text-3xl font-extrabold text-emerald-900/10 select-none">
                                {{ $step['no'] ?? '' }}
                            </span>
                        </div>
                        <h3 class="font-bold text-gray-800 text-sm md:text-base mb-1.5">
                            {{ $step['judul'] ?? '' }}
                        </h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            {{ $step['deskripsi'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>

            @if($showHeroBtn || $showHeaderBtn)
                <div class="mt-7 text-center">
                    <a href="{{ route('pendaftaran.create') }}" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs md:text-sm font-bold px-6 py-3 rounded-xl transition shadow-sm">
                        <span>Mulai Pendaftaran Online</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Bagian Tentang Kami (Sistem Tab Dinamis dari Settings) -->
    <section id="profil-section" class="max-w-7xl mx-auto px-4 py-8" x-data="{ tab: '{{ $firstProfilKey }}' }">
        <div class="bg-white p-6 rounded-2xl shadow-sm border">
            <h2 class="text-2xl font-bold text-emerald-900 mb-6 border-b pb-3">Tentang Kami</h2>

            <!-- Tombol Tab Profil -->
            <div class="flex flex-wrap gap-2 mb-6">
                @foreach($profilSections as $pSec)
                    <button
                        type="button"
                        @click="tab = '{{ $pSec['key'] }}'"
                        :class="tab === '{{ $pSec['key'] }}' ? 'bg-emerald-800 text-white shadow' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-4 py-2 rounded-xl text-xs md:text-sm font-semibold transition"
                    >
                        {{ $pSec['label'] }}
                    </button>
                @endforeach
            </div>

            <!-- Konten Tiap Tab Profil -->
            @foreach($profilSections as $pSec)
                <div x-show="tab === '{{ $pSec['key'] }}'" class="space-y-3 text-gray-700 text-sm md:text-base leading-relaxed">
                    <h3 class="font-bold text-emerald-800 text-lg">{{ $pSec['label'] }}</h3>
                    @if(count($pSec['lines']) > 1)
                        <ol class="list-decimal list-inside space-y-1">
                            @foreach($pSec['lines'] as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ol>
                    @elseif(count($pSec['lines']) === 1)
                        <p>{{ $pSec['lines'][0] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <!-- Bagian Pendaftaran Santri Baru (Sistem Tab Dinamis dari Settings) -->
    <section id="psb-section" class="max-w-7xl mx-auto px-4 py-8" x-data="{ psbtab: '{{ $firstPsbKey }}' }">
        <div class="bg-emerald-50 border border-emerald-200 p-6 rounded-2xl shadow-sm">
            <h2 class="text-2xl font-bold text-emerald-900 mb-6 border-b border-emerald-200 pb-3">Pendaftaran Santri Baru</h2>

            <!-- Tombol Tab PSB -->
            <div class="flex flex-wrap gap-2 mb-6">
                @foreach($psbTabs as $tabItem)
                    <button
                        type="button"
                        @click="psbtab = '{{ $tabItem['key'] }}'"
                        :class="psbtab === '{{ $tabItem['key'] }}' ? 'bg-emerald-800 text-white shadow' : 'bg-white text-emerald-900 border border-emerald-200 hover:bg-emerald-100'"
                        class="px-4 py-2 rounded-xl text-xs md:text-sm font-semibold transition"
                    >
                        {{ $tabItem['title'] }}
                    </button>
                @endforeach
            </div>

            <!-- Konten Tiap Tab PSB -->
            @foreach($psbTabs as $tabItem)
                <div x-show="psbtab === '{{ $tabItem['key'] }}'" class="space-y-2 text-gray-700 text-sm md:text-base">
                    <h3 class="font-bold text-emerald-800 text-lg">{{ $tabItem['heading'] }}</h3>
                    @if(count($tabItem['lines']) > 1)
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($tabItem['lines'] as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ul>
                    @elseif(count($tabItem['lines']) === 1)
                        <p>{{ $tabItem['lines'][0] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <!-- Bagian Hubungi Kami (Google Maps & Lokasi) -->
    <section id="hubungi-kami" class="max-w-7xl mx-auto px-4 py-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border">
            <h3 class="text-xl font-bold text-emerald-800 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Lokasi & Hubungi Kami
            </h3>
            <p class="text-gray-600 text-sm mb-4">{{ $alamatTeks }}</p>

            <div class="w-full h-80 rounded-xl overflow-hidden border shadow-inner">
                <iframe
                    width="100%"
                    height="100%"
                    frameborder="0"
                    scrolling="no"
                    marginheight="0"
                    marginwidth="0"
                    src="{{ $mapEmbedUrl }}">
                </iframe>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-4 text-xs mt-10">
        &copy; 2026 Sistem Informasi PSB Pesantren Al-Hulaemiyah. All rights reserved.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-brand-photo').forEach(function (el) {
                const rawScale = parseFloat(el.getAttribute('data-logo-scale') || '1');
                const rawX = parseFloat(el.getAttribute('data-logo-x') || '0');
                const rawY = parseFloat(el.getAttribute('data-logo-y') || '0');

                const scale = Number.isNaN(rawScale) ? 1 : Math.max(0.5, Math.min(2.5, rawScale));
                const x = Number.isNaN(rawX) ? 0 : Math.max(-50, Math.min(50, rawX));
                const y = Number.isNaN(rawY) ? 0 : Math.max(-50, Math.min(50, rawY));

                el.style.transform = 'translate(' + x + '%, ' + y + '%) scale(' + scale + ')';
            });

            const slides = Array.from(document.querySelectorAll('.js-hero-slide'));
            const dots = Array.from(document.querySelectorAll('.js-hero-dot'));

            slides.forEach(function (slide) {
                const src = slide.getAttribute('data-hero-src');
                if (src) {
                    slide.style.backgroundImage = 'url("' + src + '")';
                }
            });

            if (slides.length > 1) {
                let activeIndex = 0;

                function showSlide(index) {
                    activeIndex = ((index % slides.length) + slides.length) % slides.length;
                    slides.forEach(function (slide, idx) {
                        if (idx === activeIndex) {
                            slide.classList.remove('opacity-0', 'pointer-events-none');
                            slide.classList.add('opacity-100');
                        } else {
                            slide.classList.remove('opacity-100');
                            slide.classList.add('opacity-0', 'pointer-events-none');
                        }
                    });
                    dots.forEach(function (dot, idx) {
                        if (idx === activeIndex) {
                            dot.classList.remove('bg-white/60');
                            dot.classList.add('bg-amber-400', 'scale-125');
                        } else {
                            dot.classList.remove('bg-amber-400', 'scale-125');
                            dot.classList.add('bg-white/60');
                        }
                    });
                }

                dots.forEach(function (dot, idx) {
                    dot.addEventListener('click', function () {
                        showSlide(idx);
                    });
                });

                setInterval(function () {
                    showSlide(activeIndex + 1);
                }, 15000);
            }
        });
    </script>

</body>
</html>