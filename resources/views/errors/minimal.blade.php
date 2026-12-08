{{-- Replaces Laravel's default error layout. No auth or database calls: this must render when those are broken. --}}
<x-layouts.dasar :judul="trim($__env->yieldContent('title'))">
    <main class="mx-auto flex min-h-dvh max-w-md flex-col items-start justify-center gap-4 px-4">
        <span class="tag-kode">Kode @yield('code')</span>
        <h1 class="text-2xl font-extrabold">@yield('message')</h1>
        <a href="/" class="tombol tombol-utama">Ke halaman utama</a>
    </main>
</x-layouts.dasar>
