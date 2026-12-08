@props(['judul' => null, 'kembali' => null])
<x-layouts.dasar :judul="$judul">
    <header class="bg-brand text-white print:hidden">
        <div class="mx-auto flex min-h-16 max-w-6xl items-center justify-between gap-3 px-4">
            @if ($kembali)
                <a href="{{ $kembali }}" class="-ml-2 flex min-h-11 items-center gap-1.5 rounded-lg px-2 font-bold hover:bg-brand-tua focus-visible:outline-aqua">
                    <x-ikon nama="kembali" /> Kembali
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center text-xl font-extrabold tracking-tight focus-visible:outline-aqua">Lapor RT</a>
            @endif

            <div class="flex items-center gap-3">
                <span class="hidden text-sm font-semibold sm:block">{{ auth()->user()->name }}</span>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="min-h-11 rounded-lg border border-white/60 px-3 text-sm font-bold hover:bg-brand-tua focus-visible:outline-aqua">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    @if (session('pesan'))
        <div class="mx-auto max-w-6xl px-4 pt-4 print:hidden">
            <div role="status" class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-brand-terang bg-white px-4 py-2.5 font-semibold">
                <p class="flex items-center gap-2 py-1"><x-ikon nama="centang" class="text-brand" /> {{ session('pesan') }}</p>
                @if (session('dihapus'))
                    <form method="post" action="{{ route('barang.restore', session('dihapus')) }}">
                        @csrf
                        <button class="tombol tombol-garis min-h-11">Batalkan hapus</button>
                    </form>
                @elseif (session('tersimpan'))
                    <a href="{{ route('barang.show', session('tersimpan')) }}" class="tombol tombol-garis min-h-11">Lihat</a>
                @endif
            </div>
        </div>
    @endif

    <main class="mx-auto max-w-6xl px-4 py-5">
        {{ $slot }}
    </main>
</x-layouts.dasar>
