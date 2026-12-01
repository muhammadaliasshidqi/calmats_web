{{-- Gambar dengan fallback. Jika file belum ada, tampil blok abu-abu hangat berlabel placeholder. --}}
@props([
  'src' => null,
  'alt' => '',
  'label' => 'Foto placeholder',
  'imgClass' => '',
  'priority' => false,
])
@php
  $url = $src && str_starts_with($src, 'products/')
    ? '/storage/'.ltrim($src, '/')
    : ($src ? asset($src) : null);
@endphp
<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-[2px] bg-paper']) }} x-data="{ ok: @js((bool) $src) }">
  @if ($src)
    <img
      src="{{ $url }}"
      alt="{{ $alt }}"
      width="1200"
      height="1500"
      @if ($priority) fetchpriority="high" @else loading="lazy" @endif
      class="absolute inset-0 h-full w-full object-cover text-transparent {{ $imgClass }}"
      x-show="ok"
      x-on:error="ok = false"
    >
  @endif
  <div x-show="!ok" class="absolute inset-0 grid place-items-center px-4 text-center text-xs text-stone">{{ $label }}</div>
</div>
