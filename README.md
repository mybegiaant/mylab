# MyLab

Sistem Peminjaman Laboratorium Komputer (Lab 1 – Lab 5) berbasis Laravel.

## Fitur Utama

- **Filter & Tampilan Jadwal**: Pencarian berdasarkan kelas, mata kuliah, dosen, atau ruangan; filter Prodi (`PTI`, `SI`), Jenis (`Teori`, `Praktik`, `Jadwal Kosong`), Hari (`Senin`–`Sabtu` dengan penanda hari ini), dan Ruangan (`Lab 1`–`Lab 5`); pilihan tampilan `Tabel`, `Grid`, dan `Kelas`; serta bottom sheet filter pada tampilan ponsel.
- **Ruangan Terbatas**: Hanya menampilkan dan mengizinkan Lab 1 sampai Lab 5 pada filter jadwal, formulir peminjaman, pindah jadwal, dan master lab.
- **Dashboard Peminjam**: Menampilkan peminjaman yang disetujui (semua pengguna), riwayat pengajuan pribadi, dan jadwal lab.
- **Formulir Peminjaman**: Input jam mulai format 24 jam (`HH:MM`), durasi dalam menit, perhitungan jam selesai otomatis, serta validasi format dan deteksi bentrok jadwal.
- **Manajemen Admin**: Persetujuan peminjaman, pindah jadwal, impor jadwal CSV, master lab & pengguna, serta laporan.

## Menjalankan Secara Lokal

1. Salin `.env.example` menjadi `.env` dan atur koneksi database.
2. Instal dependensi:
   ```bash
   composer install
   ```
3. Generate key aplikasi dan jalankan migrasi:
   ```bash
   php artisan key:generate
   php artisan migrate
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
