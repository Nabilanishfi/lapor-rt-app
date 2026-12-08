# CLAUDE.md — Lapor RT (Aplikasi Pencatatan Barang Bagian Rumah Tangga)

## 1. Konteks & Tujuan Utama
Aplikasi ini dibuat untuk menggantikan alur kerja manual tim Rumah Tangga (RT) RSUD yang sebelumnya memotret barang, mengunggahnya ke Google Drive, lalu mencatatnya secara manual ke Spreadsheet.
**Prinsip Desain Utama:** *Zero-training UX*. Staf RT harus bisa langsung memotret barang dan menyimpannya dalam hitungan detik dari HP tanpa perlu membaca buku panduan panjang.

## 2. Tech Stack & Wajib Dipatuhi
- **Framework:** Laravel 13.x
- **Bahasa:** PHP 8.3 (gunakan *strict typing*, *typed properties*, *enums*, dan *readonly properties* jika relevan)
- **Database:** PostgreSQL (test memakai SQLite di memori)
- **Frontend:** Blade + Tailwind CSS via Vite (hasil build ikut di repo, tanpa CDN) + Alpine.js untuk interaktivitas ringan
- **Warna:** `#028183` (utama, teks putih), `#0FA69D` (garis/ikon, jangan untuk teks kecil), `#00D4C6` (aksen, teks gelap), putih.
- **Bahasa UI & Konten:** Bahasa Indonesia yang natural, ramah pengguna lapangan, jelas, dan tidak kaku.

## 3. Fitur Utama & Alur User Experience (Mobile-First)
Bangun aplikasi dengan pendekatan **Mobile-First** (karena staf RT memotret barang menggunakan kamera HP di lapangan), namun tetap responsif rapi di layar Desktop untuk admin/rekap.

1. **Halaman Utama / Dashboard Cepat (`/`):**
   - Tombol aksi utama yang besar dan mencolok di bagian atas/bawah layar: **"+ Catat & Foto Barang"**.
   - Ringkasan singkat angka hari ini/total aset (Total Barang, Kondisi Baik, Perlu Perbaikan/Rusak).
   - Daftar barang terbaru dalam bentuk *card* visual (menampilkan thumbnail foto barang, nama barang, lokasi/ruangan, kondisi, dan waktu catat).
   - Pencarian instan & filter cepat berdasarkan Lokasi/Ruangan atau Kondisi.

2. **Alur "Foto Langsung Tercatat" (1 Layar Tanpa Langkah Berbelit):**
   - Input foto mendukung dua tombol: kamera (`capture="environment"`) dan galeri (tanpa `capture`).
   - **Auto-Preview & Auto-Compress Client-Side:** Sebelum di-upload ke server, kecilkan/kompres resolusi gambar via HTML5 Canvas di browser (maksimal lebar ~1200px, kualitas JPEG ~80%) agar upload tetap ngebut meski sinyal RS kurang stabil dan hemat storage.
   - **Kode Barang Otomatis:** Sistem otomatis membuat kode unik (misal: `RT-202612-0001`) sehingga user tidak perlu mengetik nomor urut manual.
   - **Form Minimalis (satu layar; satu catatan = satu kondisi):**
     - Foto Barang *(wajib)*
     - Nama Barang *(wajib, dengan quick-chips saran umum seperti: Kursi Roda, AC, Kasur Pasien, Meja Kerja, Lemari, TV, Dispenser)*
     - Lokasi / Ruangan *(wajib, pilih dari daftar atau ketik baru langsung)*
     - Jumlah & Satuan *(default: `1` Unit)*
     - Kondisi *(pill/radio button visual: `Baik`, `Rusak Ringan`, `Rusak Berat`)*
     - Catatan Singkat *(opsional)*

3. **Fitur Kreatif Penambah Nilai (Creative Edge):**
   - **Export Excel / CSV 1-Klik:** Pengganti spreadsheet lama — tombol "Unduh Rekap Excel (.csv)" (pemisah `;`, UTF-8 BOM) langsung menghasilkan file rapi siap buka di Excel/Google Sheets sesuai filter aktif.
   - **Label QR / Kartu Barang Siap Cetak:** Setiap barang punya halaman detail bersih dengan kode QR yang mengarah ke URL detail barang tersebut (berguna untuk ditempel di fisik barang).
   - **Log Riwayat Kondisi:** Jika kondisi barang diperbarui (misal dari `Baik` ke `Rusak Ringan`), catat riwayat perubahannya secara otomatis.

## 4. Arsitektur Kode & Kualitas Backend
- Semua halaman wajib login. Tanpa registrasi, 2FA, atau passkey. Hapus barang bersifat soft delete.
- Terapkan pemisahan tanggung jawab yang bersih:
  - Gunakan **Form Request** untuk validasi input (`StoreBarangRequest`, `UpdateBarangRequest`).
  - Gunakan **PHP 8.3 Enum** untuk `KondisiBarang` (`baik`, `rusak_ringan`, `rusak_berat`) lengkap dengan helper label & warna badge Tailwind.
  - Gunakan **Service / Action Class** (`BarangService`) untuk logika penyimpanan gambar ke `storage/app/public/barang`, generate kode otomatis, dan pembuatan data.
- Pastikan keamanan dasar aktif: CSRF protection, validasi MIME image (`jpg, jpeg, png, webp`), sanitasi output Blade, dan mencegah N+1 query (`with()`).

## 5. Kemudahan Demo & Testing (Sangat Penting!)
Aplikasi ini akan diuji/didemo langsung oleh tim penilai. Pastikan hal berikut tersedia dan berjalan mulus tanpa error:
1. **Database Seeder Lengkap (`DatabaseSeeder`):**
   - Buat akun demo siap pakai:
     - Email: `rt@rsud.local` | Password: `password`
   - Buat **12–15 data dummy barang rumah tangga RSUD** yang realistis (Ruang IGD, Poli Anak, Rawat Inap Melati, Gudang RT, Lobby Utama, dll.) lengkap dengan gambar placeholder lokal yang otomatis di-generate via PHP GD saat `php artisan db:seed` dijalankan (sehingga foto langsung tampil tanpa butuh koneksi internet dan tidak broken image!).
2. **One-Click Demo Login:**
   - Pada halaman login, sediakan tombol **"Masuk Cepat (Akun Demo RT)"** yang otomatis mengisi kredensial atau langsung login sebagai staf RT agar penguji tidak repot mengetik email/password.
3. **Storage Link Otomatis / Terdokumentasi:**
   - Pastikan rute/tampilan foto tetap aman meskipun penguji lupa menjalankan `php artisan storage:link` (misalnya sediakan fallback route preview gambar atau pastikan instruksi setup sangat ringkas).
4. **Feature Tests:**
   - Sertakan minimal 3–5 test PHPUnit/Pest dasar (uji halaman utama, simpan barang dengan upload foto palsu `UploadedFile::fake()->image()`, update kondisi, dan export CSV) yang lulus saat dijalankan dengan `php artisan test`.

## 6. Dokumentasi Wajib untuk Pengumpulan
Buat dan perbarui dua file ini di root repository sebelum selesai:
1. **`README.md`:** Panduan instalasi super singkat (maksimal 5 langkah command: `composer install`, copy `.env`, `php artisan key:generate`, `php artisan migrate --seed`, `php artisan serve`), akun demo, dan daftar fitur utama.
2. **`PROSES_PENGERJAAN.txt`:** Deskripsi singkat, jujur, dan terstruktur mengenai proses pengerjaan aplikasi ini menggunakan AI (Claude Code), meliputi:
   - Identitas pembuat: **Nabila Nishfi Ramadhani**
   - Tools AI yang digunakan (Claude Code)
   - Alur perancangan solusi (mengapa memilih konsep *foto-langsung-tercatat*, kompresi foto client-side, auto-kode barang, dan seeder gambar offline)
   - Daftar fitur yang berhasil dibangun.

## 7. Aturan Eksekusi untuk Claude
- Jangan gunakan package pihak ketiga yang berat atau butuh API key berbayar agar aplikasi bisa langsung jalan secara lokal hanya dengan PHP 8.3 + PostgreSQL.
- Setelah menulis kode, selalu jalankan migrasi, seeder (`php artisan migrate:fresh --seed`), dan suite test (`php artisan test`) untuk memverifikasi tidak ada error syntax, missing view, atau broken query.
- Pastikan tampilan bersih, kontras warna nyaman dibaca, tombol cukup besar untuk jempol di layar smartphone, dan bebas dari pesan error teknis mentah.