# Sistem Informasi Inventaris Bahan Baku — UMKM Chicken William

Sistem informasi inventaris berbasis web yang dirancang untuk menggantikan pencatatan persediaan manual (kertas) pada UMKM kuliner **Chicken William**. Aplikasi ini memfokuskan alur kerja pada pencatatan bahan masuk, pencatatan bahan keluar (pesanan pelanggan, *compliment*, dan keperluan lain), pembaruan sisa stok otomatis di sistem, peringatan batas minimum (*stock alert*), serta pelacakan riwayat transaksi persediaan.

Proyek ini dikembangkan sebagai bagian dari mata kuliah **Capstone Design Project**, Program Studi S1 Sistem Informasi, Fakultas Rekayasa Industri, Universitas Telkom (2026), menggunakan metode **Rapid Application Development (RAD)**.

---

## Tim Pengembang

| NIM | Nama Anggota |
| :--- | :--- |
| 102022300404 | Bahaa Azzikra Azhar Arma |
| 102022300348 | Avanindra Wira Wicaksana |
| 102022330193 | Amanda Zuhra Azis |

---

## Fitur Utama & Hak Akses Pengguna (RBAC)

Sistem membatasi akses berdasarkan tiga peran operasional di Chicken William:

| Fitur / Modul | Pemilik Usaha (`owner`) | Admin / Kasir (`admin_kasir`) | Koki (`koki`) |
| :--- | :---: | :---: | :---: |
| Autentikasi / Login (KF-01) | Ya | Ya | Ya |
| Kelola Data Bahan Baku & Stok Awal (KF-02) | Lihat saja | Penuh (CRUD) | Lihat saja |
| Atur Batas Minimum Stok (KF-03) | Ya / Lihat | Ya | Tidak |
| Catat Bahan Baku Masuk (KF-04) | Tidak | Ya | Tidak |
| Catat Bahan Baku Keluar — Pesanan, *Compliment*, Lainnya (KF-05) | Tidak | Ya | Tidak |
| Pembaruan Sisa Stok Otomatis & Validasi Masukan (KF-06, KF-10) | Otomatis | Otomatis | Otomatis |
| Dashboard Pemantauan Sisa Stok (KF-07) | Ya | Ya | Ya |
| Peringatan Batas Minimum / *Stock Alert* (KF-08) | Ya | Ya | Ya |
| Riwayat Perubahan Stok / Audit Trail (KF-09) | Ya | Ya | Tidak |

---

## Batasan Ruang Lingkup Sistem

Untuk menjaga fokus sesuai spesifikasi pengembangan:
* **Tidak terintegrasi langsung dengan POS:** Pengurangan stok otomatis dihitung berdasarkan pencatatan transaksi bahan keluar yang dimasukkan ke dalam sistem ini.
* **Notifikasi di dalam sistem:** *Stock alert* ditampilkan langsung pada antarmuka web (tanpa layanan berbayar seperti WhatsApp API/SMS Gateway).
* **Di luar ruang lingkup:** Pengadaan otomatis ke pemasok, pencatatan pesanan pelanggan, laporan keuangan (laba rugi), dan halaman *company profile*.
* **Desain *Mobile-First*:** Antarmuka dibuat ringkas, responsif untuk layar ponsel dan tablet, tombol mudah ditekan, serta menggunakan istilah harian gerai (*stok awal, bahan masuk, bahan keluar, compliment*).

---

## Struktur Data Konseptual

1. **`users`** — Menyimpan data akun dan peran (`id`, `nama`, `username`, `password_hash`, `role`, `created_at`). Data pribadi diminimalkan sesuai prinsip UU PDP.
2. **`bahan_baku`** — Menyimpan master bahan baku (`id`, `nama_bahan`, `satuan`, `stok_awal`, `stok_sekarang`, `batas_minimum`, `updated_at`).
3. **`transaksi_persediaan`** — Menyimpan log perubahan stok (`id`, `bahan_baku_id`, `user_id`, `jenis_transaksi` [`masuk` | `keluar`], `kategori_keluar` [`pesanan_pelanggan` | `compliment` | `lainnya` | `null`], `jumlah`, `stok_sebelum`, `stok_sesudah`, `keterangan`, `created_at`).

---

## Tahapan Konstruksi (Metode RAD)

Pengembangan kode dibagi menjadi tiga modul utama agar cepat divalidasi bersama pengguna:
1. **Modul 1:** Autentikasi berbasis peran (*RBAC*) dan Pengelolaan Data Bahan Baku.
2. **Modul 2:** Transaksi Persediaan (Bahan Masuk & Bahan Keluar), pembaruan saldo stok otomatis, dan validasi stok tidak boleh negatif/melebihi sisa.
3. **Modul 3:** Dashboard Pemantauan Stok, indikator *Stock Alert* (`stok_sekarang <= batas_minimum`), dan halaman Riwayat Transaksi.

---

## Teknologi yang Digunakan

* **Frontend:** Blade, Tailwind CSS, dan Alpine.js
* **Backend:** Laravel 13
* **Database:** SQLite untuk pengembangan lokal; koneksi lain dapat diatur melalui `.env`

---

## Instalasi & Menjalankan Secara Lokal

```bash
# Install dependensi PHP dan frontend
composer install
npm install

# Siapkan environment dan database SQLite
cp .env.example .env
php artisan key:generate
php artisan migrate --seed

# Jalankan aplikasi dan asset frontend di terminal terpisah
php artisan serve
npm run dev
```

### Akun Demo Modul 1

| Peran | Username | Kata sandi |
| :--- | :--- | :--- |
| Pemilik usaha | `owner` | `password` |
| Admin / kasir | `admin_kasir` | `password` |
| Koki | `koki` | `password` |

Seeder juga menambahkan delapan bahan baku awal. Akun dan kata sandi demo hanya untuk pengembangan lokal; ganti sebelum aplikasi digunakan di lingkungan produksi.

Jika database sudah menggunakan skema akun Laravel lama, buat cadangan database lalu jalankan `php artisan migrate --seed`. Migrasi kompatibilitas mempertahankan nama dan kata sandi yang sudah ter-hash, membentuk username dari bagian alamat email sebelum `@`, dan memberi akun lama peran `admin_kasir`. Alamat email lama dihapus; migrasi ini tidak dapat di-rollback, jadi pulihkan cadangan untuk membatalkannya.

### Modul 1

Halaman **Data Bahan Baku** memerlukan autentikasi. Admin/kasir dapat mengelola bahan baku, pemilik usaha dapat memperbarui Batas Minimum, dan koki memiliki akses baca saja. Akun baru tidak dapat mendaftar sendiri.