# IFosed - InFormatika untan Opinionated Skripsi EDitor

IFosed (InFormatika untan Opinionated Skripsi EDitor) adalah aplikasi berbasis web yang dirancang untuk membuat skripsi berdasarkan FORMAT SKRIPSI INFORMATIKA UNTAN dengan fitur penyuntingan langsung dan pratinjau real-time.

## Mengapa IFosed?

IFosed hadir untuk menjawab berbagai masalah klasik yang sering dihadapi mahasiswa saat menyusun skripsi menggunakan pengolah kata konvensional, antara lain:

- **Penomoran Halaman yang Rumit**: Mengotomatisasi perpindahan format nomor halaman (Romawi ke Angka) antar bab dan bagian tanpa perlu pusing dengan *section breaks*.
- **Kekeliruan Caption Gambar & Tabel**: Menjamin penomoran caption (misal: Gambar 4.1) tetap menggunakan angka arab meskipun berada di Bab yang menggunakan nomor Romawi (Bab IV).
- **Daftar Gambar & Tabel Otomatis**: Menghasilkan daftar gambar dan tabel yang selalu sinkron, teratur, dan sesuai dengan urutan kemunculannya di dokumen.

## Fitur Utama

- **Manajemen Proyek Terstruktur**: Kelola skripsi Anda dalam struktur Proyek, Bab (Chapter), dan Bagian (Section).
- **Rich Text Editor**: Editor berbasis Tiptap untuk pengalaman penyuntingan teks yang intuitif dan kaya fitur.
- **Live Preview**: Lihat perubahan dokumen Anda secara real-time dengan tampilan yang mendekati hasil cetak (Wysiwyg).
- **Formulir Khusus**: Tersedia formulir khusus untuk elemen dokumen standar seperti Lembar Pernyataan, Lembar Pengesahan, Abstrak, Cover.
- **Autentikasi Pengguna**: Sistem login dan registrasi yang aman menggunakan Laravel Breeze.
- **Desain Responsif**: Antarmuka modern yang dibangun dengan Tailwind CSS dan Vue.js.

## Prasyarat

Pastikan Anda telah menginstal perangkat lunak berikut di mesin Anda:

- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & pnpm
- Database (SQLite didukung secara default)

## Memulai (Getting Started)

### 1. Clone Repositori

```bash
git clone https://github.com/username/ifosed.git
cd ifosed
```

### 2. Inisialisasi Proyek

Anda dapat menggunakan perintah setup cepat yang sudah disediakan:

```bash
composer run setup
```

*Perintah di atas akan menjalankan: composer install, copy .env, key:generate, migrate, pnpm install, dan pnpm build.*

#### Inisialisasi Manual (Jika diperlukan)

Jika Anda ingin menjalankan langkah-langkah secara manual:

```bash
# Instal dependensi PHP
composer install

# Salin file environment
cp .env.example .env

# Generate application key
php artisan key:generate

# Jalankan migrasi database
# Pastikan database sudah terkonfigurasi di .env
php artisan migrate

# Instal dependensi JavaScript
pnpm install
```

### 3. Menjalankan Aplikasi

Untuk menjalankan server pengembangan (backend & frontend secara bersamaan):

```bash
composer run skripsi
```

Atau secara terpisah:

```bash
# Terminal 1 (Backend)
php artisan serve

# Terminal 2 (Frontend)
pnpm dev
```

Aplikasi dapat diakses melalui `http://localhost:8000`.

## Tech Stack

- **Backend**: [Laravel 12](https://laravel.com)
- **Frontend**: [Vue 3](https://vuejs.org) dengan [Inertia.js](https://inertiajs.com)
- **Styling**: [Tailwind CSS](https://tailwindcss.com)
- **Editor**: [Tiptap](https://tiptap.dev)
- **Document Processing**: [PHPWord](https://github.com/PHPOffice/PHPWord)

## Pengguna Testing

Anda dapat menggunakan akun berikut untuk mencoba aplikasi (jika sudah menjalankan seeder):
- **Email**: `test@g.c`
- **Password**: `12345678`

---
Dibuat dengan ❤️ untuk kemudahan penulisan skripsi.
