@php
    $aktif = array_filter($filter, fn ($nilai) => $nilai !== '');
    $tautan = fn (string $kondisi) => route('dashboard', array_filter([...$aktif, 'kondisi' => $filter['kondisi'] === $kondisi ? '' : $kondisi]));
@endphp
<x-layouts.app>
    <div x-data="pencarian" class="pb-24 md:pb-0">
        {{-- Fixed under the thumb on phones, part of the page on desktop. --}}
        <div class="fixed inset-x-0 bottom-0 z-10 border-t border-garis bg-white p-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] md:static md:mb-5 md:flex md:items-center md:justify-between md:border-0 md:bg-transparent md:p-0">
            <h1 class="hidden text-2xl font-extrabold md:block">Barang Rumah Tangga</h1>
            <a href="{{ route('barang.create') }}" class="tombol tombol-aksi min-h-14 w-full text-lg md:w-auto md:px-8">
                <x-ikon nama="kamera" class="size-6" /> + Catat &amp; Foto Barang
            </a>
        </div>

        <section id="ringkasan" data-segar aria-label="Ringkasan kondisi barang" class="panel">
            <p class="flex flex-wrap items-baseline gap-x-2">
                <span class="text-4xl font-extrabold tabular-nums">{{ number_format($totalUnit, 0, ',', '.') }}</span>
                <span class="font-bold">unit barang</span>
                <span class="text-sm text-redup">dari {{ $totalCatatan }} catatan, {{ $hariIni }} baru hari ini</span>
            </p>

            @if ($totalUnit > 0)
                <div class="mt-3 flex h-3 gap-0.5 overflow-hidden rounded-full" aria-hidden="true">
                    @foreach (App\Enums\KondisiBarang::cases() as $kondisi)
                        <div class="{{ $kondisi->warnaIsi() }}" style="flex-grow: {{ $perKondisi[$kondisi->value] ?? 0 }}"></div>
                    @endforeach
                </div>
            @endif

            <div class="mt-3 grid grid-cols-3 gap-2">
                @foreach (App\Enums\KondisiBarang::cases() as $kondisi)
                    @php($dipilih = $filter['kondisi'] === $kondisi->value)
                    <a href="{{ $tautan($kondisi->value) }}" @if ($dipilih) aria-current="true" @endif
                        class="rounded-xl border-2 px-2.5 py-2 {{ $dipilih ? 'border-tinta' : 'border-transparent' }} {{ $kondisi->badge() }} hover:border-current">
                        <span class="block text-2xl font-extrabold tabular-nums">{{ $perKondisi[$kondisi->value] ?? 0 }}</span>
                        <span class="block text-xs font-bold sm:text-sm">{{ $kondisi->label() }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        <form x-ref="form" action="{{ route('dashboard') }}" method="get" role="search" @submit.prevent="cari" class="mt-4 grid gap-2 md:grid-cols-[1fr_16rem]">
            <input type="hidden" name="kondisi" value="{{ $filter['kondisi'] }}">
            <div class="relative">
                <label for="q" class="sr-only">Cari nama, kode, atau ruangan</label>
                <x-ikon nama="cari" class="pointer-events-none absolute top-3.5 left-3.5 text-redup" />
                <input id="q" name="q" type="search" value="{{ $filter['q'] }}" placeholder="Cari nama, kode, atau ruangan" class="isian pl-11" autocomplete="off" @input.debounce.300ms="cari">
            </div>
            <div>
                <label for="lokasi" class="sr-only">Saring menurut ruangan</label>
                <select id="lokasi" name="lokasi" class="isian" @change="cari">
                    <option value="">Semua ruangan</option>
                    @foreach ($daftarLokasi as $lokasi)
                        <option value="{{ $lokasi }}" @selected($filter['lokasi'] === $lokasi)>{{ $lokasi }}</option>
                    @endforeach
                </select>
            </div>
            <noscript><button class="tombol tombol-utama">Cari</button></noscript>
        </form>

        <p x-cloak x-show="memuat" role="status" class="mt-3 text-sm font-semibold text-redup">Mencari barang...</p>
        <div x-cloak x-show="gagal" role="alert" class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-berat-lembut px-4 py-2 font-semibold text-berat">
            <span>Daftar gagal dimuat. Periksa sinyal.</span>
            <button type="button" class="tombol tombol-garis min-h-11" @click="cari">Coba lagi</button>
        </div>

        <section id="hasil" data-segar aria-label="Daftar barang" class="mt-5" :class="memuat && 'opacity-60'">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-extrabold">
                    {{ $aktif ? $barangs->total().' barang cocok' : 'Terbaru dicatat' }}
                    @if ($filter['kondisi'] === 'perlu_perbaikan') <span class="font-semibold text-redup">(perlu perbaikan)</span> @endif
                </h2>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($aktif)
                        <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center px-2 text-sm font-bold text-brand-tua underline">Hapus saringan</a>
                    @endif
                    @if ($barangs->total() > 0)
                        <a href="{{ route('barang.csv', $aktif) }}" class="tombol tombol-garis min-h-11 text-sm"><x-ikon nama="unduh" /> Unduh Rekap Excel (.csv)</a>
                        <a href="{{ route('barang.label', $aktif) }}" class="tombol tombol-garis min-h-11 text-sm"><x-ikon nama="cetak" /> Cetak label QR</a>
                    @endif
                </div>
            </div>

            @if ($barangs->isEmpty())
                <div class="panel py-10 text-center">
                    <p class="font-extrabold">{{ $aktif ? 'Tidak ada barang yang cocok.' : 'Belum ada barang tercatat.' }}</p>
                    <p class="mt-1 text-redup">{{ $aktif ? 'Coba kata lain atau hapus saringannya.' : 'Tekan "Catat & Foto Barang" untuk memulai.' }}</p>
                </div>
            @else
                <ul class="grid gap-3 md:grid-cols-3 lg:grid-cols-4">
                    @foreach ($barangs as $barang)
                        <li>
                            <a href="{{ route('barang.show', $barang) }}" class="flex h-full gap-3 rounded-2xl border border-garis bg-white p-2.5 hover:border-brand-terang md:flex-col">
                                <img src="{{ $barang->fotoUrl() }}" alt="Foto {{ $barang->nama }}" width="400" height="300" loading="lazy" class="size-24 shrink-0 rounded-xl bg-dasar object-cover md:aspect-[4/3] md:h-auto md:w-full">
                                <span class="flex min-w-0 flex-1 flex-col items-start gap-1">
                                    <span class="tag-kode">{{ $barang->kode }}</span>
                                    <span class="w-full leading-snug font-extrabold break-words">{{ $barang->nama }}</span>
                                    <span class="w-full text-sm break-words text-redup">{{ $barang->lokasi }} · {{ $barang->jumlah }} {{ $barang->satuan }}</span>
                                    <span class="mt-auto flex w-full flex-wrap items-center justify-between gap-1 pt-1">
                                        <x-badge-kondisi :kondisi="$barang->kondisi" />
                                        <time datetime="{{ $barang->created_at->toIso8601String() }}" class="text-xs text-redup">{{ $barang->created_at->diffForHumans() }}</time>
                                    </span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                {{ $barangs->links('partials.halaman') }}
            @endif
        </section>
    </div>
</x-layouts.app>
