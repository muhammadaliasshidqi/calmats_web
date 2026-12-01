@php
  $products = \App\Models\Product::query()
    ->published()
    ->where('is_featured', true)
    ->orderBy('sort_order')
    ->take(6)
    ->get();
@endphp
<section class="mx-auto max-w-[1440px] px-4 py-14 sm:px-6 sm:py-20 lg:px-12 lg:py-24">
  <div class="flex flex-wrap items-end justify-between gap-4 border-b border-mist pb-5">
    <h2 class="font-serif text-3xl tracking-[-0.03em] sm:text-5xl">Featured Pieces</h2>
    <a href="{{ route('shop') }}" class="link-line">View all</a>
  </div>

  @if ($products->isNotEmpty())
    <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:grid-cols-3 lg:gap-x-8 lg:gap-y-12">
      @foreach ($products as $p)
        <x-product-card :p="$p" />
      @endforeach
    </div>
  @else
    <div class="mt-8 border border-dashed border-ink/20 bg-paper/60 px-6 py-14 text-center">
      <p class="font-serif text-2xl italic">Koleksi pilihan sedang disiapkan.</p>
    </div>
  @endif
</section>
