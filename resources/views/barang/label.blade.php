<x-layouts.app judul="Label QR" :kembali="route('dashboard')">
    <div class="print:hidden">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-extrabold">Label siap tempel ({{ $label->count() }})</h1>
            @if ($label->isNotEmpty())
                <button type="button" onclick="window.print()" class="tombol tombol-utama"><x-ikon nama="cetak" /> Cetak sekarang</button>
            @endif
        </div>
        @if ($lokal)
            <p class="mb-4 rounded-xl bg-ringan-lembut px-4 py-3 font-semibold text-ringan">QR ini mengarah ke "localhost" sehingga tidak bisa dibuka dari HP. Buka aplikasi lewat alamat IP jaringan sebelum mencetak.</p>
        @endif
        @if ($total > $label->count())
            <p class="mb-4 text-redup">Menampilkan {{ $label->count() }} dari {{ $total }} label. Saring per ruangan untuk mencetak sisanya.</p>
        @endif
        @if ($label->isEmpty())
            <p class="panel text-center font-semibold">Tidak ada barang untuk dicetak.</p>
        @endif
    </div>

    <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 print:grid-cols-2 print:gap-2">
        @foreach ($label as ['barang' => $barang, 'qr' => $qr])
            <li class="flex break-inside-avoid items-center gap-3 rounded-r-xl rounded-l-3xl border-2 border-tinta bg-white p-3">
                <span class="size-3 shrink-0 rounded-full border-2 border-tinta" aria-hidden="true"></span>
                <div class="w-24 shrink-0 [&>svg]:h-auto [&>svg]:w-full" role="img" aria-label="Kode QR {{ $barang->kode }}">{!! $qr !!}</div>
                <div class="min-w-0">
                    <p class="text-xs font-bold">Rumah Tangga RSUD</p>
                    <p class="font-mono text-sm font-bold">{{ $barang->kode }}</p>
                    <p class="leading-snug font-extrabold break-words">{{ $barang->nama }}</p>
                    <p class="text-sm break-words">{{ $barang->lokasi }}</p>
                </div>
            </li>
        @endforeach
    </ul>
</x-layouts.app>
