<x-layouts.app :judul="$barang->nama" :kembali="route('dashboard')">
    <div class="grid gap-4 lg:grid-cols-[1fr_22rem] lg:items-start">
        <div class="space-y-4">
            <article class="panel">
                <img src="{{ $barang->fotoUrl() }}" alt="Foto {{ $barang->nama }}" width="1200" height="900" fetchpriority="high" class="aspect-[4/3] max-h-[22rem] w-full rounded-xl bg-dasar object-contain">
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="tag-kode text-sm">{{ $barang->kode }}</span>
                    <x-badge-kondisi :kondisi="$barang->kondisi" />
                </div>
                <h1 class="mt-2 text-2xl font-extrabold break-words">{{ $barang->nama }}</h1>
                <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1.5">
                    <dt class="text-redup">Ruangan</dt><dd class="font-semibold break-words">{{ $barang->lokasi }}</dd>
                    <dt class="text-redup">Jumlah</dt><dd class="font-semibold">{{ $barang->jumlah }} {{ $barang->satuan }}</dd>
                    <dt class="text-redup">Dicatat</dt><dd class="font-semibold">{{ $barang->created_at->translatedFormat('d F Y, H:i') }}{{ $barang->user ? ' oleh '.$barang->user->name : '' }}</dd>
                    @if ($barang->catatan)
                        <dt class="text-redup">Catatan</dt><dd class="font-semibold break-words">{{ $barang->catatan }}</dd>
                    @endif
                </dl>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('barang.edit', $barang) }}" class="tombol tombol-garis">Ubah data</a>
                    <form method="post" action="{{ route('barang.destroy', $barang) }}">
                        @csrf @method('delete')
                        <button class="tombol border border-berat bg-white text-berat hover:bg-berat-lembut">Hapus barang</button>
                    </form>
                </div>
            </article>
        </div>

        <div class="space-y-4">
            <form method="post" action="{{ route('barang.kondisi', $barang) }}" class="panel space-y-3">
                @csrf @method('patch')
                <fieldset>
                    <legend class="mb-2 font-extrabold">Kondisi sekarang</legend>
                    <x-pilih-kondisi :terpilih="$barang->kondisi->value" />
                </fieldset>
                <div>
                    <label for="keterangan" class="label-isian">Apa yang terjadi? <span class="font-normal text-redup">(boleh kosong)</span></label>
                    <input id="keterangan" name="keterangan" maxlength="500" class="isian">
                </div>
                @if ($errors->any()) <p role="alert" class="text-sm font-semibold text-berat">{{ $errors->first() }}</p> @endif
                <button class="tombol tombol-utama w-full">Simpan kondisi</button>
            </form>

            <section class="panel" aria-labelledby="judul-riwayat">
                <h2 id="judul-riwayat" class="font-extrabold">Riwayat kondisi</h2>
                <ol class="mt-3">
                    @foreach ($barang->riwayat as $catatan)
                        <li class="relative border-l-2 border-garis pb-4 pl-4 last:border-transparent last:pb-0">
                            <span class="absolute top-1.5 -left-[7px] size-3 rounded-full {{ $catatan->kondisi_baru->warnaIsi() }}" aria-hidden="true"></span>
                            <p class="font-bold">
                                {{ $catatan->kondisi_lama ? $catatan->kondisi_lama->label().' menjadi ' : '' }}{{ $catatan->kondisi_baru->label() }}
                            </p>
                            @if ($catatan->keterangan) <p class="break-words">{{ $catatan->keterangan }}</p> @endif
                            <p class="text-sm text-redup">{{ $catatan->created_at->translatedFormat('d M Y, H:i') }}{{ $catatan->user ? ' · '.$catatan->user->name : '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section class="panel text-center" aria-labelledby="judul-qr">
                <h2 id="judul-qr" class="font-extrabold">Label QR</h2>
                <div class="mx-auto mt-2 w-40 [&>svg]:h-auto [&>svg]:w-full" role="img" aria-label="Kode QR menuju halaman {{ $barang->kode }}">{!! $qr !!}</div>
                <a href="{{ route('barang.label', ['kode' => $barang->kode]) }}" class="tombol tombol-garis mt-3 w-full"><x-ikon nama="cetak" /> Cetak label</a>
            </section>
        </div>
    </div>
</x-layouts.app>
