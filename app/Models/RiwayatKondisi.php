<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\KondisiBarang;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property KondisiBarang|null $kondisi_lama
 * @property KondisiBarang $kondisi_baru
 * @property string|null $keterangan
 * @property Carbon $created_at
 * @property-read User|null $user
 */
#[Fillable(['kondisi_lama', 'kondisi_baru', 'keterangan', 'user_id'])]
class RiwayatKondisi extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return ['kondisi_lama' => KondisiBarang::class, 'kondisi_baru' => KondisiBarang::class];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
