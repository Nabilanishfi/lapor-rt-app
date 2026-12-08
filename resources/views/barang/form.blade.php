@php
    $baru = ! $barang->exists;
    $judul = $baru ? 'Catat Barang' : 'Ubah '.$barang->nama;
    $satuan = old('satuan', $barang->satuan);
@endphp
<x-layouts.app :judul="$judul" :kembali="$baru ? route('dashboard') : route('barang.show', $barang)">
    <form method="post" action="{{ $baru ? route('barang.store') : route('barang.update', $barang) }}" enctype="multipart/form-data" novalidate
        x-data="formBarang(@js($baru ? null : $barang->fotoUrl()))" @submit="kirim"
        class="mx-auto grid max-w-4xl gap-4 md:grid-cols-2 md:items-start">
        @csrf
        @unless ($baru) @method('put') @endunless

        <h1 class="text-2xl font-extrabold md:col-span-2">{{ $judul }}</h1>

        @if ($errors->any())
            <div role="alert" class="rounded-xl bg-berat-lembut px-4 py-3 font-semibold text-berat md:col-span-2">
                <ul>
                    @foreach ($errors->all() as $pesan) <li>{{ $pesan }}</li> @endforeach
                </ul>
                @if ($baru) <p class="mt-1 font-normal">Pilih fotonya sekali lagi sebelum menyimpan.</p> @endif
            </div>
        @endif

        <section x-ref="areaFoto" aria-labelledby="judul-foto" class="panel md:sticky md:top-4">
            <h2 id="judul-foto" class="label-isian">Foto barang</h2>

            <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-brand-terang bg-dasar">
                <template x-if="pratinjau">
                    <img :src="pratinjau" alt="Pratinjau foto barang" width="400" height="300" class="size-full object-contain">
                </template>
                <p x-show="!pratinjau" class="px-6 text-center font-semibold text-redup">Belum ada foto</p>
                <p x-cloak x-show="memproses" role="status" class="absolute inset-0 flex items-center justify-center bg-white/90 font-bold">Menyiapkan foto...</p>
            </div>

            <input x-ref="foto" type="file" name="foto" class="hidden" accept="image/*">
            <div class="mt-3 grid grid-cols-2 gap-2">
                <label class="tombol tombol-utama cursor-pointer px-2 whitespace-nowrap has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-tinta">
                    <x-ikon nama="kamera" /> <span x-text="pratinjau ? 'Foto Ulang' : 'Ambil Foto'">Ambil Foto</span>
                    <input type="file" accept="image/*" capture="environment" class="sr-only" @change="pilih">
                </label>
                <label class="tombol tombol-garis cursor-pointer px-2 whitespace-nowrap has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-brand">
                    <x-ikon nama="galeri" /> Dari Galeri
                    <input type="file" accept="image/*" class="sr-only" @change="pilih">
                </label>
            </div>
            <p x-cloak x-show="ukuran" class="mt-2 text-sm text-redup">Foto sudah dikecilkan: <span x-text="ukuran"></span></p>
            <p x-cloak x-show="galat" x-text="galat" role="alert" class="mt-2 rounded-lg bg-berat-lembut px-3 py-2 text-sm font-semibold text-berat"></p>
            <noscript><p class="mt-2 text-sm font-semibold text-berat">Aktifkan JavaScript untuk menambahkan foto.</p></noscript>
        </section>

        <div class="panel space-y-5">
            <div>
                <label for="nama" class="label-isian">Nama barang</label>
                <input x-ref="nama" id="nama" name="nama" value="{{ old('nama', $barang->nama) }}" maxlength="120" class="isian" placeholder="Contoh: Kursi Roda" required>
                <div class="mt-2 flex flex-wrap gap-2" role="group" aria-label="Saran nama barang">
                    @foreach ($saranNama as $saran)
                        <button type="button" class="saran" @click="$refs.nama.value = @js($saran)">{{ $saran }}</button>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="lokasi" class="label-isian">Lokasi / Ruangan</label>
                <input x-ref="lokasi" id="lokasi" name="lokasi" value="{{ old('lokasi', $barang->lokasi) }}" maxlength="120" list="daftar-lokasi" class="isian" placeholder="Pilih atau ketik ruangan baru" required>
                <datalist id="daftar-lokasi">
                    @foreach ($daftarLokasi as $lokasi) <option value="{{ $lokasi }}"> @endforeach
                </datalist>
                <div class="mt-2 flex flex-wrap gap-2" role="group" aria-label="Ruangan yang sering dipakai">
                    @foreach ($daftarLokasi->take(5) as $lokasi)
                        <button type="button" class="saran" @click="$refs.lokasi.value = @js($lokasi)">{{ $lokasi }}</button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-[1fr_8rem] gap-3">
                <div>
                    <label for="jumlah" class="label-isian">Jumlah</label>
                    <div class="flex gap-1.5">
                        <button type="button" class="tombol tombol-garis w-12 shrink-0 px-0" aria-label="Kurangi jumlah" @click="$refs.jumlah.stepDown()"><x-ikon nama="kurang" /></button>
                        <input x-ref="jumlah" id="jumlah" name="jumlah" type="number" inputmode="numeric" min="1" max="100000" value="{{ old('jumlah', $barang->jumlah) }}" class="isian min-w-0 text-center font-bold" required>
                        <button type="button" class="tombol tombol-garis w-12 shrink-0 px-0" aria-label="Tambah jumlah" @click="$refs.jumlah.stepUp()"><x-ikon nama="tambah" /></button>
                    </div>
                </div>
                <div>
                    <label for="satuan" class="label-isian">Satuan</label>
                    <select id="satuan" name="satuan" class="isian">
                        @foreach (collect(['Unit', 'Buah', 'Set', 'Pasang', 'Lembar'])->push($satuan)->unique() as $pilihan)
                            <option @selected($satuan === $pilihan)>{{ $pilihan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <fieldset>
                <legend class="label-isian">Kondisi</legend>
                <x-pilih-kondisi :terpilih="old('kondisi', $barang->kondisi->value)" />
                <p class="mt-1.5 text-sm text-redup">Kalau kondisi unitnya beda-beda, catat terpisah.</p>
            </fieldset>

            <div>
                <label for="catatan" class="label-isian">Catatan <span class="font-normal text-redup">(boleh kosong)</span></label>
                <textarea id="catatan" name="catatan" rows="2" maxlength="500" class="isian py-3" placeholder="Contoh: roda kiri macet">{{ old('catatan', $barang->catatan) }}</textarea>
            </div>

            <div class="space-y-2">
                <button class="tombol tombol-utama min-h-14 w-full text-lg" :aria-busy="mengirim">
                    <span x-text="mengirim ? 'Menyimpan...' : @js($baru ? 'Simpan' : 'Simpan perubahan')">{{ $baru ? 'Simpan' : 'Simpan perubahan' }}</span>
                </button>
                @if ($baru)
                    <button name="lanjut" value="1" class="tombol tombol-garis w-full">Simpan &amp; foto barang berikutnya</button>
                    <p class="text-center text-sm text-redup">Ruangannya tetap terisi.</p>
                @endif
            </div>
        </div>
    </form>
</x-layouts.app>
