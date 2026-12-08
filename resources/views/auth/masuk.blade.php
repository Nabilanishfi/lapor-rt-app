<x-layouts.dasar judul="Masuk">
    <main class="mx-auto flex min-h-dvh max-w-md flex-col justify-center gap-6 px-4 py-8">
        <div>
            <span class="tag-kode">RT-{{ now()->format('Ym') }}</span>
            <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-brand">Lapor RT</h1>
            <p class="mt-1 text-lg text-redup">Foto barangnya, langsung tercatat.</p>
        </div>

        @if (config('app.demo_login'))
            <form method="post" action="{{ route('login.store') }}">
                @csrf
                <input type="hidden" name="email" value="rt@rsud.local">
                <input type="hidden" name="password" value="password">
                <button class="tombol tombol-aksi min-h-14 w-full text-lg">Masuk Cepat (Akun Demo RT)</button>
            </form>
        @endif

        <form method="post" action="{{ route('login.store') }}" class="panel space-y-4">
            @csrf
            @error('email')
                <p role="alert" class="rounded-lg bg-berat-lembut px-3 py-2 text-sm font-semibold text-berat">{{ $message }}</p>
            @enderror
            <div>
                <label for="email" class="label-isian">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="isian" autocomplete="username" required>
            </div>
            <div>
                <label for="password" class="label-isian">Kata sandi</label>
                <input id="password" name="password" type="password" class="isian" autocomplete="current-password" required>
            </div>
            <button class="tombol tombol-utama w-full">Masuk</button>
        </form>
    </main>
</x-layouts.dasar>
