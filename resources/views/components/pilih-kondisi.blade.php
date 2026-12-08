@props(['terpilih'])
<div class="grid grid-cols-3 gap-2">
    @foreach (App\Enums\KondisiBarang::cases() as $kondisi)
        <label class="relative">
            <input type="radio" name="kondisi" value="{{ $kondisi->value }}" class="peer sr-only" @checked($terpilih === $kondisi->value)>
            <span class="flex h-full min-h-16 flex-col items-center justify-center rounded-xl border-2 border-garis px-1 py-2 text-center text-redup peer-checked:border-current peer-focus-visible:outline-3 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand {{ match ($kondisi->value) {
                'baik' => 'peer-checked:bg-baik-lembut peer-checked:text-baik',
                'rusak_ringan' => 'peer-checked:bg-ringan-lembut peer-checked:text-ringan',
                default => 'peer-checked:bg-berat-lembut peer-checked:text-berat',
            } }}">
                <span class="text-sm font-extrabold">{{ $kondisi->label() }}</span>
                <span class="text-xs">{{ $kondisi->keterangan() }}</span>
            </span>
        </label>
    @endforeach
</div>
