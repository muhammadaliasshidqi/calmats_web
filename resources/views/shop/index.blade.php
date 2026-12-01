@php
  $baseQuery = array_filter([
    'q' => $search,
    'category' => $activeCategory,
    'featured' => $featuredOnly ? '1' : null,
    'availability' => $availability,
    'price' => $priceRange,
    'size' => $selectedSize,
    'sort' => $sort === 'latest' ? null : $sort,
  ], fn ($value) => filled($value));

  $hasFilters = $search !== '' || $activeCategory !== '' || $featuredOnly || $availability !== '' || $priceRange !== '' || $selectedSize !== '' || $sort !== 'latest';
  $sizes = ['S', 'M', 'L', 'XL', 'XXL', 'XXXL'];
  $priceOptions = [
    '' => 'All prices',
    'under_250k' => 'Under Rp 250.000',
    '250k_500k' => 'Rp 250.000 - 500.000',
    '500k_plus' => 'Rp 500.000 +',
  ];
  $availabilityOptions = [
    '' => 'All status',
    'ready' => 'Ready Stock',
    'preorder' => 'Pre-order',
    'sold_out' => 'Sold Out',
  ];
@endphp

<x-layouts.app title="Catalog, CALMATS">
  <section
    class="mx-auto max-w-[1440px] px-4 pb-24 pt-8 sm:px-6 lg:px-12 lg:pt-12"
    x-data="{
      mobileFiltersOpen: false,
      closeFilters() {
        this.mobileFiltersOpen = false;
        this.$nextTick(() => this.$refs.filterTrigger?.focus());
      }
    }"
    x-on:keydown.escape.window="if (mobileFiltersOpen) closeFilters()"
  >
    {{-- Page header matching FigCraft Catalog --}}
    <header class="pb-6 lg:pb-8">
      <nav aria-label="Breadcrumb" class="text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-stone">
        <a href="{{ route('home') }}" class="transition-colors hover:text-accent">CALMATS</a>
        <span class="mx-1.5" aria-hidden="true">/</span>
        <span class="text-ink">SHOP</span>
      </nav>
      <h1 class="mt-3 text-3xl font-normal tracking-[-0.025em] text-ink sm:text-4xl">Products</h1>
    </header>

    <div class="grid gap-8 lg:grid-cols-[240px_minmax(0,1fr)] lg:gap-10">
      {{-- Mobile filter trigger + sort row --}}
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist pb-4 lg:hidden">
        <button
          x-ref="filterTrigger"
          type="button"
          class="inline-flex min-h-11 items-center gap-2 rounded-[2px] border border-mist bg-surface px-4 text-xs font-medium text-ink transition-colors hover:border-ink/40"
          x-on:click="mobileFiltersOpen = !mobileFiltersOpen"
          :aria-expanded="mobileFiltersOpen"
          aria-controls="catalog-sidebar-filters"
        >
          <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4" /></svg>
          <span>Filter and sort</span>
          @if ($hasFilters)
            <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
          @endif
        </button>

        <form method="GET" action="{{ route('shop') }}" class="flex items-center gap-2">
          @foreach ($baseQuery as $key => $val)
            @continue($key === 'sort')
            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
          @endforeach
          <x-select-dropdown
            name="sort"
            :value="$sort"
            label="Sort: Featured"
            :disabled="$search !== ''"
            :auto-submit="true"
            :options="[
              'latest' => 'Sort: Terbaru',
              'oldest' => 'Sort: Terlama',
              'price_asc' => 'Sort: Harga terendah',
              'price_desc' => 'Sort: Harga tertinggi',
            ]"
          />
        </form>
      </div>

      {{-- Left Sidebar Filters (FigCraft Desktop + Collapsible Mobile) --}}
      <aside
        id="catalog-sidebar-filters"
        x-bind:class="mobileFiltersOpen ? 'block' : 'hidden lg:block'"
        class="space-y-6 border-b border-mist pb-8 lg:border-b-0 lg:pb-0"
        aria-label="Filter produk"
      >
        {{-- Search Product --}}
        <form
          method="GET"
          action="{{ route('shop') }}"
          x-data="{
            timer: null,
            init() {
              if (sessionStorage.getItem('calmats-refocus-search') === '1') {
                sessionStorage.removeItem('calmats-refocus-search');
                const input = this.$refs.searchInput;
                if (input) {
                  input.focus({ preventScroll: true });
                  const len = input.value.length;
                  input.setSelectionRange(len, len);
                }
              }
            },
            submitDebounced() {
              clearTimeout(this.timer);
              this.timer = setTimeout(() => {
                sessionStorage.setItem('calmats-refocus-search', '1');
                this.$el.requestSubmit();
              }, 450);
            }
          }"
          class="space-y-2 border-b border-mist pb-6"
        >
          @foreach ($baseQuery as $key => $val)
            @continue($key === 'q' || $key === 'sort')
            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
          @endforeach
          <label for="catalog-search" class="sr-only">Search Product</label>
          <div class="relative">
            <input
              x-ref="searchInput"
              id="catalog-search"
              type="search"
              name="q"
              value="{{ $search }}"
              placeholder="Search Product"
              x-on:input="submitDebounced()"
              class="h-11 w-full rounded-[2px] border border-mist bg-surface pl-3.5 pr-9 text-xs text-ink placeholder:text-stone/70 focus:border-accent"
            >
            @if ($search !== '')
              <a
                href="{{ route('shop', collect($baseQuery)->except('q')->all()) }}"
                class="absolute right-0 top-0 grid h-11 w-9 place-items-center text-base text-stone hover:text-accent"
                aria-label="Hapus pencarian"
              >&times;</a>
            @endif
          </div>
        </form>

        {{-- Product Type / Categories --}}
        <div class="border-b border-mist pb-6">
          <h2 class="text-xs font-semibold text-ink">Product Type</h2>
          <ul class="mt-3 space-y-1 text-xs">
            <li>
              <a
                href="{{ route('shop', collect($baseQuery)->except(['category', 'featured'])->all()) }}"
                @class([
                  'inline-flex min-h-9 items-center transition-colors hover:text-accent',
                  'font-semibold text-accent' => $activeCategory === '' && ! $featuredOnly,
                  'text-ink' => $activeCategory !== '' || $featuredOnly,
                ])
              >All Products</a>
            </li>
            <li>
              <a
                href="{{ route('shop', [...collect($baseQuery)->except(['category', 'featured'])->all(), 'featured' => '1']) }}"
                @class([
                  'inline-flex min-h-9 items-center transition-colors hover:text-accent',
                  'font-semibold text-accent' => $featuredOnly && $activeCategory === '',
                  'text-ink' => ! ($featuredOnly && $activeCategory === ''),
                ])
              >Featured Products</a>
            </li>
            @foreach ($categories as $category)
              <li>
                <a
                  href="{{ route('shop', [...collect($baseQuery)->except(['category', 'featured'])->all(), 'category' => $category]) }}"
                  @class([
                    'inline-flex min-h-9 items-center transition-colors hover:text-accent',
                    'font-semibold text-accent' => $activeCategory === $category,
                    'text-ink' => $activeCategory !== $category,
                  ])
                >{{ $category }}</a>
              </li>
            @endforeach
          </ul>
        </div>

        {{-- Availability --}}
        <div class="border-b border-mist pb-6">
          <h2 class="text-xs font-semibold text-ink">Availability</h2>
          <ul class="mt-3 space-y-1 text-xs">
            @foreach ($availabilityOptions as $val => $label)
              <li>
                <a
                  href="{{ route('shop', array_filter([...collect($baseQuery)->except('availability')->all(), 'availability' => $val], fn ($v) => filled($v))) }}"
                  @class([
                    'inline-flex min-h-9 items-center transition-colors hover:text-accent',
                    'font-semibold text-accent' => $availability === $val,
                    'text-ink' => $availability !== $val,
                  ])
                >{{ $label }}</a>
              </li>
            @endforeach
          </ul>
        </div>

        {{-- Price --}}
        <div class="border-b border-mist pb-6">
          <h2 class="text-xs font-semibold text-ink">Price</h2>
          <ul class="mt-3 space-y-1 text-xs">
            @foreach ($priceOptions as $val => $label)
              <li>
                <a
                  href="{{ route('shop', array_filter([...collect($baseQuery)->except('price')->all(), 'price' => $val], fn ($v) => filled($v))) }}"
                  @class([
                    'inline-flex min-h-9 items-center transition-colors hover:text-accent',
                    'font-semibold text-accent' => $priceRange === $val,
                    'text-ink' => $priceRange !== $val,
                  ])
                >{{ $label }}</a>
              </li>
            @endforeach
          </ul>
        </div>

        {{-- Size --}}
        <div>
          <h2 class="text-xs font-semibold text-ink">Size</h2>
          <div class="mt-3 grid grid-cols-5 gap-1.5 sm:grid-cols-6 lg:grid-cols-5">
            @foreach ($sizes as $size)
              @php
                $isActiveSize = $selectedSize === $size;
                $sizeQuery = collect($baseQuery)->except('size')->all();
                if (! $isActiveSize) {
                    $sizeQuery['size'] = $size;
                }
              @endphp
              <a
                href="{{ route('shop', $sizeQuery) }}"
                @class([
                  'grid min-h-11 place-items-center rounded-[2px] border text-[0.68rem] font-medium transition-colors',
                  'border-ink bg-ink text-surface' => $isActiveSize,
                  'border-mist bg-surface text-stone hover:border-ink/40 hover:text-ink' => ! $isActiveSize,
                ])
                aria-pressed="{{ $isActiveSize ? 'true' : 'false' }}"
              >{{ $size }}</a>
            @endforeach
          </div>
        </div>

        @if ($hasFilters)
          <div class="pt-2">
            <a href="{{ route('shop') }}" class="link-line">Reset filter</a>
          </div>
        @endif
      </aside>

      {{-- Right Main Product Area --}}
      <div>
        {{-- Desktop count + sort bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-mist pb-4">
          <div class="flex flex-wrap items-center gap-3 text-xs text-stone">
            <p class="tabular-nums">Menampilkan {{ $products->count() }} dari {{ $totalProducts }} produk</p>
            @if ($search !== '')
              <span aria-hidden="true">&middot;</span>
              <p class="text-ink">Hasil untuk &ldquo;{{ $search }}&rdquo;</p>
            @endif
          </div>

          <form method="GET" action="{{ route('shop') }}" class="hidden items-center gap-2 lg:flex">
            @foreach ($baseQuery as $key => $val)
              @continue($key === 'sort')
              <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <x-select-dropdown
              name="sort"
              :value="$sort"
              label="Sort: Terbaru"
              :disabled="$search !== ''"
              :auto-submit="true"
              :options="[
                'latest' => 'Sort: Terbaru',
                'oldest' => 'Sort: Terlama',
                'price_asc' => 'Sort: Harga terendah',
                'price_desc' => 'Sort: Harga tertinggi',
              ]"
            />
          </form>
        </div>

        @if ($products->isEmpty())
          <div class="mt-8 border border-dashed border-mist bg-paper/50 px-6 py-16 text-center">
            <p class="font-serif text-2xl italic sm:text-3xl">{{ $hasFilters ? 'Tidak ada produk yang cocok.' : 'Koleksi akan segera hadir.' }}</p>
            @if ($hasFilters)
              <a href="{{ route('shop') }}" class="link-line mt-4">Reset pencarian</a>
            @endif
          </div>
        @else
          <div id="collection" class="mt-6 grid scroll-mt-24 grid-cols-2 gap-x-4 gap-y-8 sm:gap-x-5 lg:grid-cols-3 lg:gap-x-6 lg:gap-y-10">
            @foreach ($products as $product)
              <x-product-card :p="$product" />
            @endforeach
          </div>

          @if ($search === '' && $products->count() < $totalProducts)
            <div class="mt-14 text-center">
              <a
                href="{{ route('shop', [...$baseQuery, 'limit' => $limit + 6]) }}"
                class="btn btn-line"
              >
                Muat lebih banyak
              </a>
            </div>
          @endif
        @endif
      </div>
    </div>
  </section>
</x-layouts.app>
