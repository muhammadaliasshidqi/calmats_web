@php
  $products = \App\Models\Product::query()
    ->published()
    ->where('is_featured', true)
    ->orderBy('sort_order')
    ->take(6)
    ->get();
@endphp
<section class="mx-auto max-w-[1440px] px-4 py-16 sm:px-6 sm:py-20 lg:px-12 lg:py-24">
  <div class="flex flex-wrap items-end justify-between gap-6 border-b border-mist pb-6">
    <div>
      <p class="eyebrow">Selected Collection</p>
      <h2 class="mt-2 font-serif text-4xl tracking-[-0.03em] sm:text-5xl">Featured Pieces</h2>
    </div>
    <a href="{{ route('shop') }}" class="link-line">View all products</a>
  </div>

  @if ($products->isNotEmpty())
    <div class="reveal mt-10 grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:grid-cols-3 lg:gap-x-8 lg:gap-y-12">
      @foreach ($products as $p)
        <x-product-card :p="$p" />
      @endforeach
    </div>
  @else
    <div class="mt-10 border border-dashed border-ink/20 bg-paper/60 px-6 py-16 text-center">
      <p class="font-serif text-3xl italic">Koleksi pilihan sedang disiapkan.</p>
      <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-stone">Produk unggulan akan tampil di sini setelah koleksi resmi ditambahkan melalui dashboard admin.</p>
    </div>
  @endif
</section>
