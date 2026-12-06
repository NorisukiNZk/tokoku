# Panduan Struktur Folder & Peta Edit Kode Tokoku

Dokumen ini dibuat supaya Anda bisa langsung menemukan file yang ingin diubah tanpa bingung mencari di dalam folder Laravel. Penamaan folder menggunakan bahasa Indonesia campur Inggris yang umum dipakai sehari-hari.

---

## 1. Peta Cepat: Mau Edit Apa? Buka File Ini!

| Ingin Mengubah Apa? | File Tampilan (HTML / Blade / CSS) | File Logika (PHP) |
| :--- | :--- | :--- |
| **Navbar, Footer, Tombol Tema, Keranjang Simpan & Bandingkan** | `resources/views/layout/web-utama.blade.php` | - |
| **Warna Tema, Font, Tombol Web Depan (CSS)** | `resources/css/app.css` | - |
| **Halaman Depan / Etalase Produk (`/`)** | `resources/views/web-publik/katalog-toko.blade.php` | `app/WebPublik/KatalogTokoPage.php` |
| **Halaman Detail Produk (`/barang/{slug}`)** | `resources/views/web-publik/detail-produk.blade.php` | `app/WebPublik/DetailProdukPage.php` |
| **Halaman Rakit PC & Diagram Casing (`/rakit-pc`)** | `resources/views/web-publik/rakit-pc.blade.php` | `app/WebPublik/RakitPcPage.php` |
| **Halaman Booking, Lacak Resi, Foto Before/After, Persetujuan 1-Klik (`/servis`)** | `resources/views/web-publik/layanan-servis.blade.php` | `app/WebPublik/LayananServisPage.php` |
| **Tampilan & CSS Khusus Panel Admin & Teknisi** | `resources/views/komponen-panel/style-panel.blade.php` | `app/Providers/Filament/AdminPanelProvider.php` |
| **Logo Brand & Tombol Cepat Topbar Admin/Teknisi** | `resources/views/komponen-panel/logo-brand.blade.php` & `tombol-topbar.blade.php` | `app/Providers/Filament/` |
| **Halaman Login, Lupa Password PIN, & Google reCAPTCHA** | `resources/views/login-staf/` & `resources/views/layout/login-split.blade.php` | `app/PanelAdmin/LoginAuth/` |
| **Beranda Utama Admin (`/admin`)** | `resources/views/panel-admin/beranda-admin.blade.php` | `app/PanelAdmin/Halaman/BerandaAdminPage.php` |
| **Laporan Omzet, Grafik SVG, Kinerja Teknisi, & Ekspor CSV** | `resources/views/panel-admin/laporan-omzet.blade.php` | `app/PanelAdmin/Halaman/LaporanOmzetPage.php` |
| **Pengaturan Nama Toko, WA, Alamat, Tarif Dasar** | `resources/views/panel-admin/pengaturan-toko.blade.php` | `app/PanelAdmin/Halaman/PengaturanTokoPage.php` |
| **Papan Kanban 4 Lajur Teknisi (`/teknisi` & `/admin/papan-bengkel`)** | `resources/views/panel-teknisi/papan-bengkel.blade.php` | `app/PanelTeknisi/Halaman/PapanBengkelPage.php` |
| **Form & Tabel CRUD Produk / Kategori** | *(Otomatis dari Filament)* | `app/PanelAdmin/MenuData/Toko/` |
| **Form & Tabel CRUD Tiket Servis / Paket Servis** | *(Otomatis dari Filament)* | `app/PanelAdmin/MenuData/Bengkel/` |
| **Tabel Simulasi Rakitan & Database Part API** | *(Otomatis dari Filament)* | `app/PanelAdmin/MenuData/RakitPc/` |
| **Tabel Akun Staf & Log Audit Read-Only** | `resources/views/panel-admin/modal-detail-audit.blade.php` | `app/PanelAdmin/MenuData/Pengaturan/` |
| **Desain Stiker Label QR Termal 58mm / 80mm** | `resources/views/cetak-print/stiker-termal.blade.php` | `app/CetakPrint/StikerTermalController.php` |
| **Halaman Error 404 & 429** | `resources/views/errors/404.blade.php` & `429.blade.php` | - |
| **Daftar Alamat URL Web Depan & Stiker** | - | `routes/web.php` |

---

## 2. Susunan Lengkap Folder Utama

### A. Folder `app/` (Semua Logika Backend PHP)

```text
app/
├── WebPublik/                 <- Logika halaman web depan (Pembeli & Pelanggan)
│   ├── KatalogTokoPage.php
│   ├── DetailProdukPage.php
│   ├── RakitPcPage.php
│   └── LayananServisPage.php
│
├── PanelAdmin/                <- Semua fitur khusus Panel Admin (/admin)
│   ├── Halaman/               <- Beranda Admin, Laporan Omzet CSV, Pengaturan Toko
│   ├── LoginAuth/             <- Login Staf, Lupa Password PIN, Reset Password
│   └── MenuData/              <- Menu tabel CRUD Admin (dikelompokkan per bidang)
│       ├── Toko/              <- ProdukResource & KategoriResource
│       ├── Bengkel/           <- TiketServisResource (+ Relasi Log & Part) & PaketServisResource
│       ├── RakitPc/           <- RakitanPcResource & KatalogPartApiResource
│       └── Pengaturan/        <- AkunStafResource & LogAuditResource (Read-Only)
│
├── PanelTeknisi/              <- Khusus Meja Kerja Teknisi (/teknisi)
│   └── Halaman/
│       └── PapanBengkelPage.php
│
├── CetakPrint/                <- Controller halaman cetak khusus staf
│   └── StikerTermalController.php
│
├── FiturLogic/                <- Otak / helper fitur utama (kompatibilitas, QR, stok, audit)
│   ├── CekKompatibilitasPc.php
│   ├── SinkronPartApi.php
│   ├── StokSparepartBengkel.php
│   ├── GeneratorQrSvg.php
│   ├── CatatLogAudit.php
│   └── CekRecaptchaGoogle.php
│
├── Models/                    <- Representasi tabel database (Product, ServiceTicket, User, dll.)
├── Providers/                 <- Pendaftaran panel Admin & Teknisi (standar Laravel)
└── Console/Commands/          <- Perintah CLI Artisan (sync part API)
```

### B. Folder `resources/` (Tampilan HTML, Blade, CSS, & JS)

```text
resources/
├── css/
│   └── app.css                <- Semua warna tema, tombol, layout responsif web depan
├── js/
│   └── app.js                 <- Script Vite web depan
└── views/
    ├── layout/                <- Kerangka utama: web-utama.blade.php & login-split.blade.php
    ├── web-publik/            <- HTML halaman depan: katalog-toko, detail-produk, rakit-pc, layanan-servis
    ├── panel-admin/           <- HTML halaman admin: beranda-admin, laporan-omzet, pengaturan-toko, modal-detail-audit
    ├── panel-teknisi/         <- HTML papan kanban teknisi: papan-bengkel.blade.php
    ├── login-staf/            <- HTML halaman login, lupa password PIN, buat password baru, kotak-recaptcha
    ├── komponen-panel/        <- CSS custom panel (style-panel.blade.php), logo-brand, tombol-topbar
    ├── cetak-print/           <- Desain stiker QR termal 58mm/80mm: stiker-termal.blade.php
    └── errors/                <- Halaman error otomatis Laravel: 404.blade.php & 429.blade.php
```

### C. Folder Standar Laravel Lainnya (Jangan Ubah Nama Foldernya)

- `routes/web.php`: Daftar alamat URL utama website.
- `database/migrations/`: Daftar skema perubahan kolom tabel database.
- `database/seeders/DatabaseSeeder.php`: Data contoh awal (akun admin/teknisi, 22 produk, paket servis, tiket contoh).
- `public/`: File publik yang langsung diakses browser (`manifest.webmanifest`, `sw.js`, `icons/`, hasil build `build/`).
- `tests/`: Kumpulan tes otomatis PHPUnit (`Feature/` & `Unit/`).

---

## 3. Catatan Penting Saat Mengedit

1. **Setelah mengedit CSS (`resources/css/app.css`) atau menambah class Tailwind baru di Blade**, jalankan:
   ```powershell
   npm run build
   ```
2. **Setelah memindahkan atau menambah class PHP baru**, perbarui autoload Composer:
   ```powershell
   $env:PHPRC = "C:\Users\Norisuki\.gemini\antigravity\scratch\tokoku\tools"
   & "C:\xampp\backup\php\php.exe" composer.phar dump-autoload
   ```
3. **Untuk mengecek apakah seluruh fitur masih aman setelah diedit**, jalankan:
   ```powershell
   $env:PHPRC = "C:\Users\Norisuki\.gemini\antigravity\scratch\tokoku\tools"
   & "C:\xampp\backup\php\php.exe" artisan test
   ```
