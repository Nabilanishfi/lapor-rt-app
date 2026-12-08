@props(['nama'])
<svg {{ $attributes->merge(['class' => 'size-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round" aria-hidden="true">
    @switch($nama)
        @case('kamera') <path d="M3 8h4l2-3h6l2 3h4v12H3z"/><circle cx="12" cy="13.5" r="3.5"/> @break
        @case('galeri') <path d="M3 4h18v16H3z"/><path d="m3 17 5-5 4 4 3-3 6 6"/><circle cx="15.5" cy="8.5" r="1.5"/> @break
        @case('cari') <circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/> @break
        @case('unduh') <path d="M12 3v12m-5-5 5 5 5-5M4 21h16"/> @break
        @case('cetak') <path d="M7 8V3h10v5M7 17H3V8h18v9h-4M7 14h10v7H7z"/> @break
        @case('kembali') <path d="M20 12H5m6-7-7 7 7 7"/> @break
        @case('centang') <path d="m4 12.5 5 5L20 6.5"/> @break
        @case('tambah') <path d="M12 5v14M5 12h14"/> @break
        @case('kurang') <path d="M5 12h14"/> @break
    @endswitch
</svg>
