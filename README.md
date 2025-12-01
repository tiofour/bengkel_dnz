# Website Profil Bengkel DNZ

Website ini dibuat menggunakan PHP Native, HTML, dan CSS.

## Fitur
1. **Halaman Publik**: Menampilkan profil, layanan, produk, dan galeri.
2. **Login Admin**: Keamanan akses ke halaman admin.
3. **Dashboard Admin**:
   - **Profil**: Edit info bengkel (nama, alamat, telepon, jam buka).
   - **Produk**: Tambah/Hapus produk (ban, sparepart, dll).
   - **Layanan**: Tambah/Hapus jenis layanan.
   - **Galeri**: Upload foto dokumentasi.

## Cara Instalasi (XAMPP / Localhost)

1. **Download & Ekstrak**
   - Download semua file ini.
   - Pindahkan folder proyek ke dalam folder `htdocs` di instalasi XAMPP Anda (biasanya `C:\xampp\htdocs\bengkel_dnz`).

2. **Buat Database**
   - Buka `http://localhost/phpmyadmin`.
   - Buat database baru dengan nama `bengkel_dnz`.
   - Klik tab **Import**, pilih file `database.sql` yang ada di dalam folder proyek ini, lalu klik **Go**.

3. **Konfigurasi (Opsional)**
   - Jika password database Anda bukan kosong (default XAMPP kosong), edit file `config.php` dan sesuaikan `$pass`.

4. **Jalankan Website**
   - Buka browser dan akses: `http://localhost/bengkel_dnz`

## Akun Admin Default
- **Username**: `admin`
- **Password**: `admin123`

Catatan: Default password pada `database.sql` sekarang menggunakan string plaintext `admin123` agar sesuai README; saat login pertama kali, skrip akan otomatis meng-upgrade password ke hash BCRYPT yang lebih aman.

## Struktur Folder
- `admin/` : Halaman-halaman dashboard admin.
- `assets/` : File CSS dan gambar (folder gambar akan dibuat otomatis saat upload).
- `config.php` : Koneksi database.
- `index.php` : Halaman utama website.