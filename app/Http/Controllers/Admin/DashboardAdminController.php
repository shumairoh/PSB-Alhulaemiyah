<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftar;
use App\Models\Setting;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class DashboardAdminController extends Controller
{
    private function pastikanKolomPendaftar(): void
    {
        if (!Schema::hasTable('pendaftars')) {
            return;
        }

        Schema::table('pendaftars', function ($table) {
            if (!Schema::hasColumn('pendaftars', 'file_kk')) {
                $table->string('file_kk')->nullable();
            }
            if (!Schema::hasColumn('pendaftars', 'file_akta')) {
                $table->string('file_akta')->nullable();
            }
            if (!Schema::hasColumn('pendaftars', 'status_verifikasi')) {
                $table->string('status_verifikasi')->default('menunggu');
            }
            if (!Schema::hasColumn('pendaftars', 'catatan_verifikasi')) {
                $table->string('catatan_verifikasi')->nullable();
            }
            if (!Schema::hasColumn('pendaftars', 'status_daftar_ulang')) {
                $table->string('status_daftar_ulang')->default('belum_bayar');
            }
            if (!Schema::hasColumn('pendaftars', 'kode_transaksi_daftar_ulang')) {
                $table->string('kode_transaksi_daftar_ulang')->nullable();
            }
            if (!Schema::hasColumn('pendaftars', 'nominal_daftar_ulang')) {
                $table->integer('nominal_daftar_ulang')->default(1500000);
            }
            if (!Schema::hasColumn('pendaftars', 'metode_bayar_daftar_ulang')) {
                $table->string('metode_bayar_daftar_ulang')->nullable();
            }
            if (!Schema::hasColumn('pendaftars', 'tanggal_bayar_daftar_ulang')) {
                $table->timestamp('tanggal_bayar_daftar_ulang')->nullable();
            }
        });
    }

    public function index()
    {
        if (!Session::has('admin_logged')) {
            return redirect()->route('admin.login');
        }

        $this->pastikanKolomPendaftar();
        $pendaftars = Pendaftar::latest()->get();
        return view('admin.dashboard', compact('pendaftars'));
    }

    public function uploadBerkas(Request $request, $id)
    {
        $this->pastikanKolomPendaftar();

        $request->validate([
            'file_kk' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'file_akta' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        $pendaftar = Pendaftar::findOrFail($id);
        $updates = [];

        if ($request->hasFile('file_kk')) {
            if (!empty($pendaftar->file_kk)) {
                $oldKk = public_path('uploads/berkas/' . basename($pendaftar->file_kk));
                if (File::exists($oldKk)) {
                    File::delete($oldKk);
                }
            }
            $fileKk = $request->file('file_kk');
            $namaKk = 'kk_' . $pendaftar->id . '_' . time() . '.' . $fileKk->getClientOriginalExtension();
            $fileKk->move(public_path('uploads/berkas'), $namaKk);
            $updates['file_kk'] = $namaKk;
        }

        if ($request->hasFile('file_akta')) {
            if (!empty($pendaftar->file_akta)) {
                $oldAkta = public_path('uploads/berkas/' . basename($pendaftar->file_akta));
                if (File::exists($oldAkta)) {
                    File::delete($oldAkta);
                }
            }
            $fileAkta = $request->file('file_akta');
            $namaAkta = 'akta_' . $pendaftar->id . '_' . time() . '.' . $fileAkta->getClientOriginalExtension();
            $fileAkta->move(public_path('uploads/berkas'), $namaAkta);
            $updates['file_akta'] = $namaAkta;
        }

        if (count($updates) > 0) {
            $updates['status_verifikasi'] = 'menunggu';
            $pendaftar->update($updates);
            return back()->with('success', 'Berkas KK & Akta berhasil dikirim. Menunggu verifikasi admin.');
        }

        return back()->with('success', 'Pilih file KK atau Akta terlebih dahulu.');
    }

    public function verifikasiPendaftar(Request $request, $id)
    {
        if (!Session::has('admin_logged')) {
            return redirect()->route('admin.login');
        }

        $this->pastikanKolomPendaftar();

        $request->validate([
            'status_verifikasi' => 'required|in:diterima,ditolak,menunggu',
            'catatan_verifikasi' => 'nullable|string|max:255',
        ]);

        $pendaftar = Pendaftar::findOrFail($id);
        $status = $request->input('status_verifikasi');

        $pendaftar->update([
            'status_verifikasi' => $status,
            'catatan_verifikasi' => $request->input('catatan_verifikasi'),
        ]);

        $labelStatus = $status === 'diterima' ? 'DITERIMA' : ($status === 'ditolak' ? 'DITOLAK' : 'MENUNGGU');
        return back()->with('success', 'Status pendaftar diperbarui menjadi ' . $labelStatus . '.');
    }

    public function bayarDaftarUlang(Request $request, $id)
    {
        $this->pastikanKolomPendaftar();

        $request->validate([
            'metode_pembayaran' => 'required|string|max:50',
        ]);

        $pendaftar = Pendaftar::findOrFail($id);

        if (($pendaftar->status_verifikasi ?? 'menunggu') !== 'diterima') {
            return back()->with('success', 'Pembayaran daftar ulang hanya tersedia setelah pendaftar dinyatakan DITERIMA.');
        }

        $settings = Schema::hasTable('tabel_settings')
            ? Setting::all()->pluck('value', 'key')
            : collect();

        $nominalDefault = (int) preg_replace('/[^0-9]/', '', (string) ($settings['nominal_daftar_ulang'] ?? '1500000'));
        $nominal = $nominalDefault > 0 ? $nominalDefault : 1500000;
        $kodeTrx = 'DU-ALH-' . strtoupper(uniqid());

        $pendaftar->update([
            'status_daftar_ulang' => 'lunas',
            'kode_transaksi_daftar_ulang' => $kodeTrx,
            'nominal_daftar_ulang' => $nominal,
            'metode_bayar_daftar_ulang' => $request->input('metode_pembayaran'),
            'tanggal_bayar_daftar_ulang' => now(),
        ]);

        return back()->with('success', 'Pembayaran daftar ulang berhasil diproses (Sandbox). Kode transaksi: ' . $kodeTrx);
    }

    public function settings()
    {
        if (!Session::has('admin_logged')) {
            return redirect()->route('admin.login');
        }

        if (!Schema::hasTable('tabel_settings')) {
            Schema::create('tabel_settings', function ($table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings', compact('settings'));
    }

    private function hapusFilePengaturanLama(?string $filename): void
    {
        if (!$filename) {
            return;
        }

        $cleanName = basename($filename);
        $fullPath = public_path('uploads/settings/' . $cleanName);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    public function updateSettings(Request $request)
    {
        if (!Session::has('admin_logged')) {
            return redirect()->route('admin.login');
        }

        if (!Schema::hasTable('tabel_settings')) {
            Schema::create('tabel_settings', function ($table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        $request->validate([
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hero_foto_1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'hero_foto_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'hero_foto_3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $existingMap = Setting::all()->pluck('value', 'key');

        if ($request->hasFile('logo')) {
            $oldLogo = $existingMap['logo'] ?? null;
            $file = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);

            Setting::updateOrCreate(
                ['key' => 'logo'],
                ['value' => $filename]
            );

            $this->hapusFilePengaturanLama($oldLogo);
        }

        foreach (['hero_foto_1', 'hero_foto_2', 'hero_foto_3'] as $field) {
            if ($request->hasFile($field)) {
                $oldPhoto = $existingMap[$field] ?? null;
                $file = $request->file($field);
                $filename = $field . '_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/settings'), $filename);

                Setting::updateOrCreate(
                    ['key' => $field],
                    ['value' => $filename]
                );

                $this->hapusFilePengaturanLama($oldPhoto);
            }
        }

        $skala = (float) $request->input('logo_skala', 1);
        $geserX = (float) $request->input('logo_geser_x', 0);
        $geserY = (float) $request->input('logo_geser_y', 0);

        $skala = max(0.5, min(2.5, round($skala, 2)));
        $geserX = max(-50, min(50, round($geserX, 1)));
        $geserY = max(-50, min(50, round($geserY, 1)));

        Setting::updateOrCreate(['key' => 'logo_skala'], ['value' => (string) $skala]);
        Setting::updateOrCreate(['key' => 'logo_geser_x'], ['value' => (string) $geserX]);
        Setting::updateOrCreate(['key' => 'logo_geser_y'], ['value' => (string) $geserY]);

        $labels = $request->input('custom_btn_label', []);
        $urls = $request->input('custom_btn_url', []);
        $customButtons = [];

        if (is_array($labels)) {
            foreach ($labels as $idx => $label) {
                $cleanLabel = trim((string) $label);
                $cleanUrl = trim((string) ($urls[$idx] ?? '#'));
                if ($cleanLabel !== '') {
                    $customButtons[] = [
                        'label' => $cleanLabel,
                        'url' => $cleanUrl !== '' ? $cleanUrl : '#',
                    ];
                }
            }
        }

        Setting::updateOrCreate(
            ['key' => 'custom_buttons_json'],
            ['value' => json_encode($customButtons, JSON_UNESCAPED_UNICODE)]
        );

        $tabTitles = $request->input('psb_tab_title', []);
        $tabBodies = $request->input('psb_tab_body', []);
        $psbTabs = [];

        if (is_array($tabTitles)) {
            foreach ($tabTitles as $idx => $title) {
                $cleanTitle = trim((string) $title);
                $cleanBody = trim((string) ($tabBodies[$idx] ?? ''));

                if ($cleanTitle !== '') {
                    $psbTabs[] = [
                        'key' => 'tab_' . ($idx + 1) . '_' . substr(md5($cleanTitle . '_' . $idx), 0, 6),
                        'title' => $cleanTitle,
                        'heading' => $cleanTitle,
                        'body' => $cleanBody,
                    ];
                }
            }
        }

        Setting::updateOrCreate(
            ['key' => 'psb_tabs_json'],
            ['value' => json_encode($psbTabs, JSON_UNESCAPED_UNICODE)]
        );

        $profilLabels = $request->input('profil_item_label', []);
        $profilContents = $request->input('profil_item_content', []);
        $profilRows = [];

        if (is_array($profilLabels)) {
            foreach ($profilLabels as $idx => $pLabel) {
                $cleanLabel = trim((string) $pLabel);
                $cleanContent = trim((string) ($profilContents[$idx] ?? ''));
                if ($cleanLabel !== '') {
                    $profilRows[] = [
                        'label' => $cleanLabel,
                        'content' => $cleanContent,
                    ];
                }
            }
        }

        Setting::updateOrCreate(
            ['key' => 'profil_items_json'],
            ['value' => json_encode($profilRows, JSON_UNESCAPED_UNICODE)]
        );

        $stepNos = $request->input('langkah_no', []);
        $stepJuduls = $request->input('langkah_judul', []);
        $stepDesks = $request->input('langkah_deskripsi', []);
        $langkahRows = [];

        if (is_array($stepJuduls)) {
            foreach ($stepJuduls as $idx => $sJudul) {
                $cleanJudul = trim((string) $sJudul);
                $cleanDesk = trim((string) ($stepDesks[$idx] ?? ''));
                $cleanNo = trim((string) ($stepNos[$idx] ?? sprintf('%02d', $idx + 1)));

                if ($cleanJudul !== '' || $cleanDesk !== '') {
                    $langkahRows[] = [
                        'no' => $cleanNo !== '' ? $cleanNo : sprintf('%02d', $idx + 1),
                        'judul' => $cleanJudul !== '' ? $cleanJudul : ('Langkah ' . ($idx + 1)),
                        'deskripsi' => $cleanDesk,
                    ];
                }
            }
        }

        if (count($langkahRows) > 0) {
            Setting::updateOrCreate(
                ['key' => 'langkah_psb_json'],
                ['value' => json_encode($langkahRows, JSON_UNESCAPED_UNICODE)]
            );
        }

        $showDaftarHeader = $request->has('tampil_tombol_daftar_header') ? '1' : '0';
        $showDaftarHero = $request->has('tampil_tombol_daftar_hero') ? '1' : '0';
        $showLoginBtn = $request->has('tampil_tombol_masuk_akun') ? '1' : '0';

        Setting::updateOrCreate(['key' => 'tampil_tombol_daftar_header'], ['value' => $showDaftarHeader]);
        Setting::updateOrCreate(['key' => 'tampil_tombol_daftar_hero'], ['value' => $showDaftarHero]);
        Setting::updateOrCreate(['key' => 'tampil_tombol_masuk_akun'], ['value' => $showLoginBtn]);

        $excluded = [
            '_token', 'logo', 'hero_foto_1', 'hero_foto_2', 'hero_foto_3',
            'logo_skala', 'logo_geser_x', 'logo_geser_y',
            'custom_btn_label', 'custom_btn_url',
            'psb_tab_title', 'psb_tab_body',
            'profil_item_label', 'profil_item_content',
            'langkah_no', 'langkah_judul', 'langkah_deskripsi',
            'tampil_tombol_daftar_header', 'tampil_tombol_daftar_hero', 'tampil_tombol_masuk_akun'
        ];

        foreach ($request->except($excluded) as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        return back()->with('success', 'Pengaturan website berhasil diperbarui & file lama yang diganti sudah dibersihkan!');
    }
}