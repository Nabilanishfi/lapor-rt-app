<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\KondisiBarang;
use App\Models\Barang;
use App\Models\User;
use App\Services\BarangService;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(BarangService $service, GambarContoh $gambar): void
    {
        $staf = User::updateOrCreate(['email' => 'rt@rsud.local'], ['name' => 'Staf Rumah Tangga', 'password' => 'password']);

        if (Barang::withTrashed()->exists()) {
            return;
        }

        // [name, room, quantity, unit, condition, note, picture, days ago]. Oldest first so codes run in order.
        $data = [
            ['Lemari Arsip Besi', 'Gudang RT', 3, 'Unit', 'baik', null, 'lemari', 24],
            ['Tempat Tidur Pasien', 'Rawat Inap Melati', 8, 'Unit', 'baik', 'Pagar samping lengkap', 'kasur', 21],
            ['AC Split 1 PK', 'Ruang IGD', 2, 'Unit', 'baik', 'Servis terakhir bulan lalu', 'ac', 18],
            ['Kursi Tunggu 4 Dudukan', 'Lobby Utama', 6, 'Set', 'baik', null, 'kursi', 15],
            ['Meja Kerja Perawat', 'Poli Anak', 2, 'Unit', 'baik', null, 'meja', 12],
            ['TV LED 43 Inci', 'Lobby Utama', 1, 'Unit', 'rusak_ringan', 'Remote tidak berfungsi', 'tv', 10],
            ['Dispenser Galon Bawah', 'Rawat Inap Melati', 2, 'Unit', 'baik', null, 'dispenser', 8],
            ['Kursi Roda', 'Ruang IGD', 4, 'Unit', 'baik', null, 'kursiroda', 6],
            ['Kursi Roda', 'Ruang IGD', 1, 'Unit', 'rusak_ringan', 'Roda kiri macet', 'kursiroda', 6],
            ['AC Split 2 PK', 'Poli Anak', 1, 'Unit', 'rusak_berat', 'Kompresor mati', 'ac', 4],
            ['Brankar Dorong', 'Ruang IGD', 3, 'Unit', 'baik', null, 'kasur', 3],
            ['Kipas Angin Dinding', 'Gudang RT', 5, 'Unit', 'rusak_berat', 'Menunggu penghapusan aset', 'kipas', 2],
            ['Lemari Linen', 'Rawat Inap Melati', 2, 'Unit', 'rusak_ringan', 'Engsel pintu lepas', 'lemari', 1],
            ['APAR 3 kg', 'Lobby Utama', 4, 'Buah', 'baik', 'Segel utuh', 'apar', 0],
        ];

        try {
            foreach ($data as $urutan => [$nama, $lokasi, $jumlah, $satuan, $kondisi, $catatan, $jenis, $hariLalu]) {
                Carbon::setTestNow(now()->subDays($hariLalu));
                $berkas = $gambar->buat($jenis, $urutan);

                $service->simpan(
                    compact('nama', 'lokasi', 'jumlah', 'satuan', 'catatan') + ['kondisi' => KondisiBarang::from($kondisi)],
                    new File($berkas),
                    $staf,
                );

                unlink($berkas);
                Carbon::setTestNow();
            }
        } finally {
            Carbon::setTestNow();
        }
    }
}
