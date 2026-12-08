# Lapor RT

Pencatatan barang Bagian Rumah Tangga RSUD: foto barangnya, isi sedikit data, langsung tercatat. Pengganti alur Google Drive dan Spreadsheet.

## Instalasi

Butuh PHP 8.3 (ekstensi `gd` dan `pdo_pgsql`), Composer, dan PostgreSQL yang sedang berjalan.

```bash
composer install
cp .env.example .env          # lalu isi DB_USERNAME dan DB_PASSWORD
php artisan key:generate
php artisan migrate --seed    # jawab "yes" bila ditawari membuat database
php artisan serve
```

Buka http://localhost:8000. Aset tampilan sudah ter-build di `public/build`, jadi Node tidak diperlukan untuk menjalankan aplikasi.

Tanpa PostgreSQL: ubah `DB_CONNECTION=sqlite` dan hapus baris `DB_DATABASE`. MySQL juga bisa (`DB_CONNECTION=mysql`, `DB_PORT=3306`).

## Akun demo

Tekan **Masuk Cepat (Akun Demo RT)** di halaman masuk, atau pakai `rt@rsud.local` dengan kata sandi `password`.

Sebelum dipakai sungguhan: set `DEMO_LOGIN=false` dan ganti kata sandi akun tersebut.

## Mencoba dari HP

Sambungkan HP ke Wi-Fi yang sama, jalankan `php artisan serve --host=0.0.0.0`, lalu buka `http://<IP-komputer>:8000` di HP. Cetak label QR dari alamat IP itu juga, karena QR berisi alamat yang sedang dipakai.

## Fitur

- Catat barang di satu layar, ambil dari kamera belakang atau galeri.
- Foto diperkecil di browser (sisi terpanjang 1200px, JPEG 80%) sebelum diunggah.
- Kode otomatis `RT-YYYYMM-0001`.
- "Simpan & foto barang berikutnya" dengan ruangan tetap terisi.
- Ringkasan kondisi yang sekaligus menjadi saringan, pencarian instan, saringan ruangan.
- Unduh rekap CSV sesuai saringan (siap dibuka di Excel berbahasa Indonesia).
- Label QR per barang atau sekaligus per saringan, siap cetak.
- Riwayat perubahan kondisi.
- Ubah data, hapus dengan tombol batalkan.

## Pengujian

```bash
php artisan test     # memakai SQLite di memori, tidak menyentuh database aplikasi
composer test        # ditambah Pint dan PHPStan
```

Setelah mengubah tampilan: `npm install && npm run build`.
