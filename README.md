# Unit Converter — Aplikasi Web Konversi Satuan Berbasis Laravel

Aplikasi web konversi satuan untuk kategori **Panjang (Length), Berat (Weight), dan Suhu (Temperature)** yang dibangun menggunakan framework Laravel dengan pemrosesan sisi server (*server-side processing*), arsitektur berlapis Route–Controller–Service–Blade, validasi fisika, serta pengujian otomatis.

- **Referensi Spesifikasi Proyek:** [roadmap.sh — Unit Converter](https://roadmap.sh/projects/unit-converter)
- **URL Aplikasi Publik:** https://laravel-unit-converter-production-bdf8361a.up.railway.app
- **Repositori Kode Sumber:** https://github.com/fersyaw-arch/laravel-unit-converter

---

## 1. Tujuan Pembelajaran dan Ruang Lingkup Fitur

Proyek ini dirancang untuk mengimplementasikan pola rekayasa perangkat lunak web modern tanpa bergantung pada basis data (*stateless web application*).

### Ruang Lingkup Fitur Utama

- **Navigasi Multi-Kategori:** Perpindahan antara halaman beranda dan tiga kategori konversi (`/converter/length`, `/converter/weight`, dan `/converter/temperature`).
- **Pemrosesan Sisi Server:** Seluruh kalkulasi dilakukan di server melalui formulir HTTP `POST` dengan pola *Post-Redirect-Get* (PRG).
- **Validasi Input dan Batas Fisik:**
  - Menolak input kosong dan teks non-numerik.
  - Menolak angka yang melampaui batas presisi floating-point.
  - Menolak nilai negatif pada besaran panjang dan berat, tetapi tetap menerima nilai nol.
  - Menerima suhu negatif yang valid dan menolak suhu di bawah batas nol mutlak.
- **Retensi State dan Perlindungan CSRF:** Mempertahankan nilai input dan pilihan satuan setelah formulir dikirim menggunakan `old()`, serta melindungi permintaan POST menggunakan token `@csrf`.
- **Antarmuka Responsif:** Menggunakan CSS murni dengan pendekatan *mobile-first* yang dikompilasi melalui Vite.

---

## 2. Daftar Satuan yang Didukung

| Kategori | Parameter URL | Satuan yang Didukung |
|---|---|---|
| Panjang (Length) | `length` | Millimeter (mm), Centimeter (cm), Meter (m), Kilometer (km), Inch, Foot, Yard, Mile |
| Berat (Weight) | `weight` | Milligram (mg), Gram (g), Kilogram (kg), Ounce, Pound |
| Suhu (Temperature) | `temperature` | Celsius, Fahrenheit, Kelvin |

---

## 3. Teknologi yang Digunakan

| Komponen | Teknologi | Persyaratan Minimum | Versi Aktual |
|---|---|---|---|
| Bahasa Pemrograman | PHP | ≥ 8.2.0 | 8.4.23 |
| Backend Framework | Laravel | Sesuai dukungan proyek | 13.x |
| Manajer Paket PHP | Composer | ≥ 2.2.0 | Perlu diverifikasi |
| Templating Engine | Laravel Blade | Bawaan Laravel | Bawaan Laravel |
| Frontend Asset Bundler | Vite + CSS Murni | Node.js ≥ 18.x | Perlu diverifikasi |
| Automated Testing | PHPUnit | Bawaan Laravel | Perlu diverifikasi |
| Penyimpanan Sesi | File / Cookie Session | Tanpa database | File / Cookie |

*Catatan: Versi Composer, Node.js, dan PHPUnit dapat diperbarui setelah diperiksa melalui terminal.*

---

## 4. Prasyarat Instalasi

Pastikan perangkat lunak berikut telah terinstal dan terdaftar pada PATH sistem operasi:

1. **PHP** versi 8.2 atau lebih baru, beserta ekstensi standar Laravel seperti `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, dan `fileinfo`.
2. **Composer** versi 2.2 atau lebih baru.
3. **Node.js** versi 18 LTS atau lebih baru beserta NPM.
4. **Git** untuk mengunduh repositori.

---

## 5. Instalasi, Konfigurasi, dan Menjalankan Aplikasi Lokal

### 5.1 Unduh Repositori Proyek

Jalankan perintah berikut pada terminal:

```bash
git clone https://github.com/fersyaw-arch/laravel-unit-converter.git
cd laravel-unit-converter
```

### 5.2 Pasang Dependensi PHP dan Frontend

```bash
composer install
npm install
```

Composer digunakan untuk memasang dependensi PHP, sedangkan NPM digunakan untuk memasang dependensi frontend.

### 5.3 Siapkan Berkas Konfigurasi Lingkungan

Pada Windows PowerShell, jalankan:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Perintah tersebut membuat berkas `.env` dan menghasilkan APP_KEY untuk kebutuhan keamanan aplikasi Laravel.

### 5.4 Konfigurasi Sesi Tanpa Database

Buka berkas `.env` dan pastikan konfigurasi berikut tersedia:

```env
APP_NAME="Unit Converter"
APP_ENV=local
APP_DEBUG=true
SESSION_DRIVER=file
CACHE_STORE=file
```

Konfigurasi ini memungkinkan aplikasi berjalan tanpa menghubungkan database.

### 5.5 Kompilasi Aset Frontend

```bash
npm run build
```

Perintah ini mengompilasi aset CSS dan JavaScript menggunakan Vite sehingga dapat digunakan oleh aplikasi.

### 5.6 Jalankan Server Pengembangan Lokal

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

---

## 6. Struktur Direktori dan Penjelasan File Penting

Berikut merupakan struktur direktori utama proyek:

```text
unit-converter/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── UnitConverterController.php
│   │   └── Requests/
│   │       └── ConvertRequest.php
│   │
│   └── Services/
│       └── UnitConverterService.php
│
├── bootstrap/
├── config/
├── database/
│
├── public/
│   ├── build/
│   ├── favicon.ico
│   └── index.php
│
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── components/
│       │   ├── category-nav.blade.php
│       │   └── conversion-result.blade.php
│       ├── converter/
│       │   ├── index.blade.php
│       │   └── partials/
│       │       ├── category-form.blade.php
│       │       └── home.blade.php
│       ├── layouts/
│       │   └── app.blade.php
│       └── welcome.blade.php
│
├── routes/
│   ├── console.php
│   └── web.php
│
├── storage/
├── tests/
│   ├── Feature/
│   │   ├── ExampleTest.php
│   │   └── UnitConverterFeatureTest.php
│   └── Unit/
│       ├── ExampleTest.php
│       └── UnitConverterServiceTest.php
│
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── phpunit.xml
└── vite.config.js
```

### Penjelasan File Penting

- **UnitConverterController.php:** Mengatur permintaan pengguna, memanggil service, dan menangani hasil konversi.
- **ConvertRequest.php:** Melakukan validasi input, batasan angka, dan satuan yang diperbolehkan.
- **UnitConverterService.php:** Menyimpan logika utama perhitungan matematis konversi satuan.
- **web.php:** Mendefinisikan rute halaman utama dan halaman konversi.
- **app.css:** Mengatur tampilan dan responsivitas antarmuka.
- **app.js:** Menyediakan kebutuhan JavaScript frontend.
- **category-nav.blade.php:** Komponen navigasi kategori.
- **conversion-result.blade.php:** Komponen untuk menampilkan hasil konversi.
- **UnitConverterServiceTest.php:** Menguji ketepatan perhitungan konversi.
- **UnitConverterFeatureTest.php:** Menguji alur aplikasi, validasi, dan respons halaman.

---

## 7. Arsitektur Aplikasi (Route – Controller – Service – Blade)

Aplikasi menerapkan pemisahan tanggung jawab (*Separation of Concerns*) tanpa menggunakan lapisan Model/Database.

### 7.1 Route (`routes/web.php`)

Mengatur alamat URL dan menghubungkan permintaan pengguna dengan controller.

Rute yang digunakan:

- `GET /` → `UnitConverterController@index`
- `GET /converter/{category}` → `UnitConverterController@show`
- `POST /converter/{category}` → `UnitConverterController@convert`

Parameter kategori dibatasi menggunakan `whereIn()` agar hanya menerima `length`, `weight`, dan `temperature`.

### 7.2 Form Request (`app/Http/Requests/ConvertRequest.php`)

- Memvalidasi permintaan sebelum masuk ke controller.
- Memastikan input memenuhi aturan validasi.
- Menangani pengalihan kembali ketika validasi gagal.

### 7.3 Controller (`app/Http/Controllers/UnitConverterController.php`)

- Menerima permintaan pengguna.
- Memanggil `UnitConverterService` melalui *Dependency Injection*.
- Menjalankan proses konversi.
- Menggunakan pola PRG untuk menghindari pengiriman formulir berulang.
- Mengirimkan hasil melalui flash session.

### 7.4 Service (`app/Services/UnitConverterService.php`)

- Berisi logika matematika murni.
- Tidak bergantung pada HTTP atau database.
- Memisahkan perhitungan dari controller agar mudah diuji dan dipelihara.

### 7.5 Blade View (`resources/views/`)

- Merender antarmuka HTML.
- Menggunakan pewarisan template `@extends` dan `@yield`.
- Menggunakan komponen Blade untuk navigasi dan hasil konversi.
- Menerapkan perlindungan terhadap *Cross-Site Scripting* melalui escaping otomatis Blade.

---

## 8. Penjelasan Algoritma Konversi dan Validasi

### A. Konversi Panjang dan Berat (Metode Satuan Dasar)

Untuk mencegah penulisan rumus terpisah bagi setiap kombinasi satuan, kategori panjang menggunakan Meter (m) sebagai satuan dasar, sedangkan kategori berat menggunakan Kilogram (kg).

Rumus umum:

```text
Nilai dasar = Nilai input × Faktor satuan asal

Nilai hasil = Nilai dasar ÷ Faktor satuan tujuan
```

Contoh konstanta standar yang digunakan:

**Panjang:**
- 1 inch = 0,0254 meter.
- 1 foot = 0,3048 meter.
- 1 yard = 0,9144 meter.
- 1 mile = 1.609,344 meter.

**Berat:**
- 1 ounce = 0,028349523125 kg.
- 1 pound = 0,45359237 kg.

### B. Konversi Suhu (Transformasi Affine Melalui Celsius)

Karena skala suhu memiliki titik nol (*offset*) yang berbeda, seluruh suhu terlebih dahulu diubah ke Celsius sebelum dikonversi ke satuan tujuan.

Rumus:

- Fahrenheit ke Celsius:

  `Tc = (Tf - 32) × 5/9`

- Kelvin ke Celsius:

  `Tc = Tk - 273,15`

- Celsius ke Fahrenheit:

  `Tf = (Tc × 9/5) + 32`

- Celsius ke Kelvin:

  `Tk = Tc + 273,15`

### C. Kebijakan Presisi dan Pembulatan

- Jika satuan asal dan tujuan identik, sistem mengembalikan nilai input tanpa operasi pembagian.
- Perhitungan internal mempertahankan presisi menggunakan tipe float PHP.
- Pembulatan dilakukan terpisah oleh service melalui fungsi pemformatan hasil.
- Hasil yang sangat kecil tidak langsung dibulatkan menjadi nol pada proses perhitungan internal.

### D. Validasi Fisik

Sistem menerapkan aturan berikut:

- Panjang dan berat tidak boleh bernilai negatif.
- Nilai nol tetap diperbolehkan.
- Suhu boleh bernilai negatif selama masih berada di atas batas nol mutlak.
- Sistem menolak input kosong, teks non-numerik, serta nilai yang tidak valid.

---

## 9. Menjalankan Automated Test

Pastikan aset frontend sudah dibangun menggunakan:

```bash
npm run build
```

Kemudian jalankan seluruh pengujian:

```bash
php artisan test
```

Untuk menjalankan pengujian secara spesifik:

```bash
php artisan test tests/Unit/UnitConverterServiceTest.php

php artisan test tests/Feature/UnitConverterFeatureTest.php
```

### Tujuan Pengujian

**Unit Test:**
- Menguji ketepatan rumus konversi panjang.
- Menguji ketepatan rumus konversi berat.
- Menguji transformasi suhu.
- Menguji pembulatan dan kondisi batas.

**Feature Test:**
- Menguji halaman utama.
- Menguji navigasi kategori.
- Menguji pengiriman formulir POST.
- Menguji validasi input.
- Menguji hasil konversi dan respons aplikasi.

---

## 10. Build Frontend dan Konfigurasi Deployment Produksi

Aplikasi dipublikasikan menggunakan Railway dengan sumber kode dari GitHub.

### A. Build Aset Produksi

Perintah yang digunakan untuk mempersiapkan aplikasi:

```bash
composer install --no-dev --optimize-autoloader

npm ci

npm run build
```

Penjelasan:

- `composer install --no-dev`: Memasang dependensi PHP produksi tanpa paket pengembangan.
- `--optimize-autoloader`: Mengoptimalkan autoloader Composer.
- `npm ci`: Memasang dependensi frontend berdasarkan package-lock.json.
- `npm run build`: Mengompilasi aset frontend untuk penggunaan produksi.

### B. Variabel Lingkungan Produksi

Atur variabel berikut pada bagian Variables di Railway:

```env
APP_NAME="Unit Converter"
APP_ENV=production
APP_DEBUG=false
APP_KEY=<APP_KEY_ANDA>
APP_URL=https://laravel-unit-converter-production-bdf8361a.up.railway.app

SESSION_DRIVER=cookie
CACHE_STORE=file
LOG_CHANNEL=stderr
```

**Catatan keamanan:**
- APP_KEY harus menggunakan key yang dihasilkan Laravel.
- Jangan mengunggah file `.env` ke repositori GitHub.
- Jangan membagikan APP_KEY kepada orang lain.
- APP_DEBUG harus bernilai `false` pada lingkungan produksi.

### C. Konfigurasi Railway

Langkah deployment:

1. Membuat repositori proyek di GitHub.
2. Menghubungkan repositori GitHub dengan Railway.
3. Memastikan Railway mendeteksi proyek Laravel.
4. Mengatur variabel lingkungan produksi.
5. Menjalankan proses build dan deployment.
6. Mengaktifkan domain publik melalui fitur Generate Domain.
7. Memastikan aplikasi dapat diakses menggunakan HTTPS.

### D. Optimasi Cache Produksi

Untuk mengoptimalkan konfigurasi Laravel, perintah berikut dapat digunakan:

```bash
php artisan config:cache

php artisan route:cache

php artisan view:cache
```

### E. Pengujian Aplikasi Publik

Setelah deployment berhasil, lakukan pemeriksaan:

- Halaman utama dapat dibuka.
- Navigasi kategori berfungsi.
- Konversi panjang berjalan dengan benar.
- Konversi berat berjalan dengan benar.
- Konversi suhu berjalan dengan benar.
- Formulir dapat dikirim melalui HTTPS.
- Tampilan CSS muncul dengan normal.
- Validasi input bekerja sebagaimana mestinya.

---

## 11. Keterbatasan Aplikasi dan Pengembangan Lanjutan

### Keterbatasan Versi Saat Ini (V1.0)

1. **Stateless Tanpa Basis Data:** Riwayat konversi sebelumnya tidak disimpan secara permanen di server. Aplikasi hanya menampilkan hasil konversi terakhir dalam satu siklus sesi.
2. **Pemisahan Desimal Titik:** Validasi numerik menggunakan format desimal titik (.) sebagai pemisah desimal.
3. **Cakupan Tiga Kategori:** Aplikasi hanya mendukung kategori panjang, berat, dan suhu sesuai ruang lingkup spesifikasi awal.

### Pengembangan Selanjutnya

- Menambahkan database relasional dan Eloquent ORM.
- Mengembangkan fitur riwayat konversi.
- Menambahkan autentikasi dan registrasi pengguna.
- Mengembangkan RESTful API.
- Menambahkan integrasi frontend interaktif.
- Mengimplementasikan CI/CD menggunakan GitHub Actions.

---

## 12. Checklist Kebersihan Repository dan Keamanan Kredensial

Sebelum melakukan pembaruan atau publikasi repository, pastikan file sensitif tidak ikut terunggah.

### Daftar File dan Direktori yang Tidak Boleh Dikomit ke Git

Pastikan `.gitignore` mencakup:

1. `.env` dan `.env.*` (kecuali `.env.example`): Berisi APP_KEY dan konfigurasi sensitif.
2. `vendor/`: Direktori dependensi PHP dari Composer.
3. `node_modules/`: Direktori dependensi JavaScript dari NPM.
4. `.phpunit.result.cache`: Berkas cache pengujian.
5. `public/build/`: Aset hasil kompilasi frontend apabila mengikuti konfigurasi build saat deployment.
6. `storage/logs/*.log`: Berkas log aplikasi.
7. `storage/framework/cache/`, `sessions/`, dan `views/`: Berkas cache dan sesi sementara.

### Rekomendasi Struktur Commit Git yang Logis

Gunakan pesan commit yang deskriptif dan sesuai dengan perubahan nyata, misalnya:

1. `chore: initialize laravel project scaffold and frontend dependencies`
2. `feat(service): implement UnitConverterService for length, weight, and temperature`
3. `feat(http): add ConvertRequest validation and UnitConverterController`
4. `feat(ui): build responsive Blade layouts and mobile-first CSS`
5. `test: add unit and feature test suites for conversions and edge cases`
6. `docs: add comprehensive technical README and deployment documentation`

---

## 13. Ringkasan Proyek untuk Portofolio Developer

**Unit Converter — Aplikasi Web Konversi Satuan (PHP / Laravel)**

Proyek ini merupakan aplikasi web untuk melakukan konversi satuan panjang, berat, dan suhu dengan pendekatan arsitektur perangkat lunak modern.

Kompetensi yang diterapkan:

- Merancang dan membangun aplikasi web konversi satuan menggunakan Laravel.
- Menerapkan arsitektur Route–Controller–Service–Blade tanpa ketergantungan database.
- Mengimplementasikan Service Layer terisolasi untuk perhitungan konversi.
- Menerapkan validasi sisi server melalui Laravel Form Request.
- Menggunakan pola Post-Redirect-Get (PRG) dan perlindungan CSRF.
- Membangun antarmuka responsif menggunakan Blade dan CSS murni.
- Menulis Unit Test dan Feature Test menggunakan PHPUnit.
- Melakukan publikasi aplikasi ke layanan cloud melalui GitHub dan Railway.

---

## 14. Pemetaan Kompetensi Pembelajaran

### A. Kompetensi yang Sudah Dipelajari

**1. Rekayasa Kebutuhan dan Arsitektur Perangkat Lunak**

Menerjemahkan spesifikasi fungsional menjadi arsitektur terstruktur berbasis pemisahan tanggung jawab (*Separation of Concerns*).

**2. Pengembangan Backend Laravel**

Pengelolaan named routes, Dependency Injection, Form Request Validation, manajemen flash session, dan retensi input formulir.

**3. Pemodelan Matematis Terisolasi**

Memisahkan logika perhitungan presisi tinggi dari lapisan HTTP dan pemformatan tampilan.

**4. Pengembangan Antarmuka Blade dan CSS Responsif**

Pewarisan template, Blade Components, tata letak responsif, dan kompilasi aset melalui Vite.

**5. Penjaminan Mutu dan Deployment**

Penulisan Unit Test dan Feature Test, pengujian kondisi batas, pengelolaan variabel lingkungan produksi, dan publikasi aplikasi berbasis Git.

### B. Kompetensi yang Perlu Ditingkatkan Selanjutnya

- Integrasi basis data relasional dan Eloquent ORM.
- Autentikasi, otorisasi, dan kebijakan akses.
- Pengembangan RESTful API.
- Otomatisasi CI/CD menggunakan GitHub Actions.

---

## 15. Ringkasan Tahap Akhir (Penutupan Proyek)

**Status Proyek:** Selesai — aplikasi Laravel Unit Converter telah dibangun, diuji, didokumentasikan, dan dipublikasikan melalui Railway.

**File yang dibuat atau diperbarui:**
- `README.md` — dokumentasi teknis proyek.
- `UnitConverterService.php` — logika perhitungan konversi.
- `ConvertRequest.php` — validasi permintaan pengguna.
- `UnitConverterController.php` — pengelolaan proses aplikasi.
- `UnitConverterServiceTest.php` dan `UnitConverterFeatureTest.php` — pengujian aplikasi.

**Konsep yang telah dipelajari:**

Penulisan dokumentasi teknis, pengelolaan repository Git, penyusunan riwayat commit, arsitektur perangkat lunak, pengujian otomatis, deployment aplikasi, dan evaluasi kompetensi pengembangan perangkat lunak.

---

**Developer:** Fersya Wulanda  
**Project:** Laravel Unit Converter  
**Version:** 1.0  
**Framework:** Laravel  
**Deployment Platform:** Railway