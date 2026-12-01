@props(['p'])
@php
  $soldOut = method_exists($p, 'isSoldOut') && $p->isSoldOut();
  $isPreorder = method_exists($p, 'hasPreorderVariants') && $p->hasPreorderVariants();
  $hasPromo = ! empty($p['compare_at_price']) && $p['compare_at_price'] > $p['price'];
@endphp
<article class="catalog-card group flex h-full flex-col">
  <a href="{{ route('shop.show', $p['slug']) }}" class="block" aria-label="Lihat detail {{ $p['name'] }}">
    <div class="product-media relative rounded-[2px]">
      <x-img class="aspect-square rounded-[2px]" :src="$p['image'] ?? null" :alt="$p['name']" label="Foto produk belum tersedia" />
      @if ($soldOut)
        <span class="absolute left-3 top-3 bg-ink px-2.5 py-1 text-[0.625rem] font-semibold uppercase tracking-[0.16em] text-surface">Sold Out</span>
      @elseif ($hasPromo)
        <span class="absolute left-3 top-3 bg-accent px-2.5 py-1 text-[0.625rem] font-semibold uppercase tracking-[0.16em] text-paper">Promo</span>
      @elseif ($isPreorder)
        <span class="absolute left-3 top-3 border border-ink/20 bg-surface px-2.5 py-1 text-[0.625rem] font-semibold uppercase tracking-[0.16em] text-ink">Pre-order</span>
      @endif
    </div>

    <div class="mt-3.5 space-y-1">
      <h3 class="text-xs font-semibold uppercase tracking-[0.12em] text-ink transition-colors group-hover:text-accent sm:text-[0.8rem]">{{ $p['name'] }}</h3>
      @unless ($soldOut)
        <div class="flex flex-wrap items-baseline gap-2.5 tabular-nums">
          <p class="text-xs font-medium @if ($hasPromo) text-accent @else text-stone @endif">Rp {{ number_format($p['price'], 0, ',', '.') }}</p>
          @if ($hasPromo)
            <p class="text-[0.7rem] text-stone line-through">Rp {{ number_format($p['compare_at_price'], 0, ',', '.') }}</p>
          @endif
        </div>
      @else
        <p class="text-xs text-stone">Lihat varian</p>
      @endunless
    </div>
  </a>
</article>
