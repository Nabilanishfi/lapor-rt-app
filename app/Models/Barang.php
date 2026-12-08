<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\KondisiBarang;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $kode
 * @property string $nama
 * @property string $lokasi
 * @property int $jumlah
 * @property string $satuan
 * @property KondisiBarang $kondisi
 * @property string|null $catatan
 * @property string $foto
 * @property int|null $user_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read User|null $user
 */
#[Fillable(['kode', 'nama', 'lokasi', 'jumlah', 'satuan', 'kondisi', 'catatan', 'foto', 'user_id'])]
class Barang extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['kondisi' => KondisiBarang::class, 'jumlah' => 'integer'];
    }

    public function getRouteKeyName(): string
    {
        return 'kode';
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<RiwayatKondisi, $this> */
    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatKondisi::class)->latest('created_at')->latest('id');
    }

    public function fotoUrl(): string
    {
        // The file name changes with every new photo, so the browser cache can be long-lived.
        return route('barang.foto', ['barang' => $this, 'v' => substr(md5($this->foto), 0, 8)]);
    }

    /**
     * Filters shared by the list, the CSV export and the label sheet.
     *
     * @param  Builder<Barang>  $query
     * @param  array{q?: string|null, lokasi?: string|null, kondisi?: string|null}  $filter
     */
    public function scopeSaring(Builder $query, array $filter): void
    {
        $cari = trim((string) ($filter['q'] ?? ''));
        $lokasi = (string) ($filter['lokasi'] ?? '');
        $kondisi = (string) ($filter['kondisi'] ?? '');

        if ($cari !== '') {
            // lower() + explicit escape behaves the same on PostgreSQL, MySQL and SQLite.
            $pola = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($cari)).'%';
            $query->where(function (Builder $q) use ($pola) {
                foreach (['nama', 'kode', 'lokasi', 'catatan'] as $kolom) {
                    $q->orWhereRaw("lower({$kolom}) like ? escape '!'", [$pola]);
                }
            });
        }

        if ($lokasi !== '') {
            $query->where('lokasi', $lokasi);
        }

        if ($kondisi === 'perlu_perbaikan') {
            $query->whereIn('kondisi', [KondisiBarang::RusakRingan, KondisiBarang::RusakBerat]);
        } elseif (KondisiBarang::tryFrom($kondisi) !== null) {
            $query->where('kondisi', $kondisi);
        }
    }
}
