# KARYA KIK — E-Commerce Produk Vokasi SMK (Ujian Praktik XII RPL)

Website e-commerce minimalis dan modern yang dibangun dengan **PHP Native** oleh siswa **Kelas XII RPL** sebagai tugas Ujian Praktik Kelulusan mata pelajaran **Kreatif, Inovatif, dan Kewirausahaan (KIK)**.

Platform ini bertujuan memasarkan produk unggulan KIK lintas jurusan di SMK:
- **TKR (Teknik Kendaraan Ringan):** Rak Sepatu Besi Minimalis 3 Susun, Tempat Sampah Besi Industrial 30L
- **TITL (Teknik Instalasi Tenaga Listrik):** Mesin Pencacah Rumput Listrik 1.5 HP, Mesin Pencacah Rumput & Kompos Mini Portable
- **DKV (Desain Komunikasi Visual):** Kaos Sablon DTF Heavyweight Cotton 24s, Paket Merchandise DKV (Tote Bag, Tumbler & Stiker)

---

## Fitur Utama
- **Desain Minimalis & Modern:** Antarmuka bersih, responsif di desktop maupun ponsel, dengan studio photography untuk setiap produk.
- **Filter & Pencarian Instan:** Filter berdasarkan jurusan (`TKR`, `TITL`, `DKV`) dan pencarian cepat produk.
- **Halaman Detail Produk:** Pemilihan varian (warna, ukuran, atau kapasitas daya), pengatur jumlah, serta tabel spesifikasi teknis lengkap.
- **Keranjang Belanja Slide-Over:** Penyimpanan keranjang persisten di browser yang sinkron otomatis hingga halaman checkout.
- **Checkout & Nota Digital Resmi:** Validasi harga produk langsung di server PHP, penerbitan nomor nota otomatis, dukungan cetak PDF (`window.print()`), dan tombol konfirmasi langsung ke WhatsApp Admin Unit Produksi.
- **Siap XAMPP & Vercel:** Struktur folder dirancang agar berjalan mulus di server lokal XAMPP maupun serverless deployment di Vercel (`vercel-php@0.9.0`).

---

## Struktur Direktori

```text
├── api/
│   └── index.php          # Entry point & router utama PHP Native
├── app/
│   ├── config.php         # Konfigurasi toko, auto-detect base path, metadata jurusan
│   ├── helpers.php        # Helper formatting Rupiah, escaping, routing, JSON response
│   ├── data/
│   │   └── products.php   # Data katalog produk KIK (TKR, TITL, DKV)
│   └── views/             # Template HTML/PHP (home, product, checkout, invoice, about, 404)
├── public/
│   ├── css/style.css      # Stylesheet minimalis & print styles untuk nota
│   ├── js/app.js          # Logika keranjang, filter katalog, & sinkronisasi checkout
│   ├── images/            # Foto produk studio KIK
│   └── favicon.svg
├── .htaccess              # Rewrite rule untuk Apache / XAMPP
├── index.php              # Entry point lokal untuk Apache / XAMPP
├── router.php             # Router untuk `php -S localhost:8000 router.php`
├── vercel.json            # Konfigurasi runtime vercel-php & routing aset statis
├── .vercelignore
└── .gitignore
```

---

## Menjalankan di Lokal (XAMPP / PHP CLI)

### Opsi 1: Menggunakan XAMPP
1. Pastikan folder project berada di `C:\xampp\htdocs\website-billy`.
2. Jalankan **Apache** dari XAMPP Control Panel.
3. Buka browser dan akses:
   `http://localhost/website-billy/`

### Opsi 2: Menggunakan PHP Built-in Server
Jalankan perintah berikut di root folder project:
```bash
php -S localhost:8000 router.php
```
Lalu buka `http://localhost:8000`.

---

## Cara Upload ke GitHub & Deploy ke Vercel

### 1. Push ke GitHub
```bash
git init
git add .
git commit -m "Initial commit: KARYA KIK E-Commerce PHP Native"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git push -u origin main
```

### 2. Deploy ke Vercel
1. Login ke [vercel.com](https://vercel.com) menggunakan akun GitHub Anda.
2. Klik **Add New... → Project**, lalu pilih repository GitHub Anda.
3. Pada **Framework Preset**, biarkan **Other**.
4. Tidak perlu mengisi Build Command atau Output Directory tambahan karena semua sudah dikonfigurasi di `vercel.json`.
5. Klik **Deploy** — Vercel akan otomatis menjalankan `api/index.php` dengan runtime `vercel-php@0.9.0` dan menyajikan aset statis dari folder `public/`.
