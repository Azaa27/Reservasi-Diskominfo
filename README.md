# Reservasi Kunjungan Diskominfo

Aplikasi web reservasi kunjungan untuk Dinas Komunikasi dan Informatika (Diskominfo) Kabupaten Ciamis, dikembangkan selama program magang Web Developer.

**Live demo:** https://reservasi-diskominfo.infinityfreeapp.com/

## Fitur utama

- Pengajuan reservasi kunjungan oleh tamu/instansi, termasuk unggah surat permohonan.
- Alur persetujuan admin dengan status `pending`, `approved`, `rejected`, dan `gagal` (otomatis bila tanggal kunjungan lewat tanpa check-in).
- Tiket kunjungan dalam format PDF yang diterbitkan setelah reservasi disetujui.
- Pencarian tiket oleh tamu melalui menu Cari Tiket.
- Check-in dan check-out tamu yang tercatat di log kehadiran.
- Panel admin untuk mengelola reservasi dan buku tamu.

## Teknologi

- PHP & Laravel (Blade)
- MySQL
- HTML, CSS, JavaScript

## Menjalankan secara lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Sesuaikan konfigurasi database di file `.env` sebelum menjalankan migrasi.

## Pengembang

Daffa Luthfianza — Web Developer Intern, Diskominfo Kabupaten Ciamis.
Portofolio: https://azaa27.github.io/portofolio-daffa-luthfianza/
