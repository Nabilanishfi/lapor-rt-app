<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\KondisiBarang;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class BarangService
{
    public const FOLDER = 'barang';

    /** @param  array<string, mixed>  $data */
    public function simpan(array $data, UploadedFile|File $foto, ?User $user): Barang
    {
        $path = $this->simpanFoto($foto);

        try {
            // Two staff saving at the same moment can compute the same number: the unique index rejects one, so retry.
            return retry(
                5,
                fn (): Barang => DB::transaction(function () use ($data, $path, $user): Barang {
                    $barang = Barang::create([...$data, 'kode' => $this->kodeBaru(), 'foto' => $path, 'user_id' => $user?->id]);
                    $this->catatRiwayat($barang, null, 'Dicatat pertama kali', $user);

                    return $barang;
                }),
                50,
                fn (Throwable $e): bool => $e instanceof UniqueConstraintViolationException,
            );
        } catch (Throwable $e) {
            Storage::disk('public')->delete($path);

            throw $e;
        }
    }

    /** @param  array<string, mixed>  $data */
    public function perbarui(Barang $barang, array $data, ?UploadedFile $foto, ?User $user, ?string $keterangan = null): Barang
    {
        $fotoLama = $barang->foto;
        $kondisiLama = $barang->kondisi;

        if ($foto !== null) {
            $data['foto'] = $this->simpanFoto($foto);
        }

        DB::transaction(function () use ($barang, $data, $kondisiLama, $keterangan, $user): void {
            $barang->update($data);

            if ($barang->kondisi !== $kondisiLama) {
                $this->catatRiwayat($barang, $kondisiLama, $keterangan, $user);
            }
        });

        if ($foto !== null) {
            Storage::disk('public')->delete($fotoLama);
        }

        return $barang;
    }

    /** Format RT-YYYYMM-0001, restarting every month. Deleted items keep their number. */
    public function kodeBaru(): string
    {
        $awalan = 'RT-'.now()->format('Ym').'-';

        $terakhir = Barang::withTrashed()
            ->where('kode', 'like', $awalan.'%')
            ->orderByRaw('length(kode) desc')
            ->orderByDesc('kode')
            ->value('kode');

        $urutan = $terakhir === null ? 1 : (int) substr((string) $terakhir, strlen($awalan)) + 1;

        return $awalan.str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
    }

    private function simpanFoto(UploadedFile|File $foto): string
    {
        $path = Storage::disk('public')->putFile(self::FOLDER, $foto);

        if ($path === false) {
            throw new RuntimeException('Foto gagal disimpan.');
        }

        return $path;
    }

    private function catatRiwayat(Barang $barang, ?KondisiBarang $lama, ?string $keterangan, ?User $user): void
    {
        $barang->riwayat()->create([
            'kondisi_lama' => $lama,
            'kondisi_baru' => $barang->kondisi,
            'keterangan' => $keterangan,
            'user_id' => $user?->id,
        ]);
    }
}
