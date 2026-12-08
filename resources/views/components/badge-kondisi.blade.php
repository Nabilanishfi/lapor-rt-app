@props(['kondisi'])
<span {{ $attributes->merge(['class' => 'inline-flex rounded-md px-2 py-0.5 text-xs font-bold whitespace-nowrap '.$kondisi->badge()]) }}>{{ $kondisi->label() }}</span>
