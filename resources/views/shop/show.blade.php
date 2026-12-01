@php
  $sizes = $product->sizes ?: ['One size'];
  $colors = collect($product->colors ?: [['name' => 'Default', 'hex' => '#191613']])
    ->map(fn ($color) => [
      'name' => $color['name'] ?? 'Default',
      'hex' => $color['hex'] ?? '#191613',
      'image' => $color['image'] ?? null,
    ])
    ->values()
    ->all();
  $variantStock = collect($product->variant_stock ?: [])
    ->map(fn ($variant) => [
      'color' => $variant['color'] ?? '',
      'size' => $variant['size'] ?? '',
      'stock' => (int) ($variant['stock'] ?? 0),
    ])
    ->values()
    ->all();
  $slides = collect($product->gallerySlides())
    ->map(function (array $slide): array {
      $path = $slide['path'];
      $url = str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')
        ? $path
        : (str_starts_with($path, 'images/') ? '/'.$path : '/storage/'.$path);

      return [
        'path' => $path,
        'url' => $url,
        'label' => $slide['label'],
      ];
    })
    ->values()
    ->all();
  $isPromo = filled($product->compare_at_price) && $product->compare_at_price > $product->price;
  $discount = $isPromo ? (int) round((1 - ($product->price / $product->compare_at_price)) * 100) : 0;
  $isSoldOut = $product->isSoldOut();
@endphp

<x-layouts.app :title="$product->name.', CALMATS'">
  <section class="mx-auto max-w-[1440px] px-4 pb-24 pt-8 sm:px-6 lg:px-12 lg:pt-12">
    <nav class="flex items-center gap-2 text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-stone" aria-label="Breadcrumb">
      <a href="{{ route('shop') }}" class="transition-colors hover:text-accent">Shop</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('shop', ['category' => $product->category]) }}" class="transition-colors hover:text-accent">{{ $product->category }}</a>
      <span aria-hidden="true">/</span>
      <span class="text-ink">{{ $product->name }}</span>
    </nav>

    <div
      class="mt-6 grid items-start gap-8 lg:grid-cols-[minmax(0,1.08fr)_minmax(24rem,.92fr)] lg:gap-12 xl:gap-16"
      x-data="{
        color: null,
        size: null,
        quantity: 1,
        colors: @js($colors),
        variants: @js($variantStock),
        slides: @js($slides),
        activeSlide: 0,
        touchStartX: null,
        isPreorder: @js($product->is_preorder),
        fallbackImage: @js($product->image),
        fallbackStock: @js($product->stock_quantity),
        imageOk: true,
        added: false,
        adding: false,
        variantNotice: '',
        slideCount() {
          return this.slides.length;
        },
        currentSlide() {
          return this.slides[this.activeSlide] ?? null;
        },
        prevSlide() {
          if (this.slideCount() <= 1) return;
          this.activeSlide = (this.activeSlide - 1 + this.slideCount()) % this.slideCount();
          this.imageOk = true;
        },
        nextSlide() {
          if (this.slideCount() <= 1) return;
          this.activeSlide = (this.activeSlide + 1) % this.slideCount();
          this.imageOk = true;
        },
        goToSlide(index) {
          if (index < 0 || index >= this.slideCount()) return;
          this.activeSlide = index;
          this.imageOk = true;
        },
        jumpToPath(path) {
          if (!path) return;
          const idx = this.slides.findIndex((slide) => slide.path === path);
          if (idx !== -1) this.goToSlide(idx);
        },
        handleTouchStart(event) {
          this.touchStartX = event.changedTouches?.[0]?.clientX ?? null;
        },
        handleTouchEnd(event) {
          if (this.touchStartX === null) return;
          const dx = (event.changedTouches?.[0]?.clientX ?? this.touchStartX) - this.touchStartX;
          this.touchStartX = null;
          if (Math.abs(dx) > 40) {
            dx < 0 ? this.nextSlide() : this.prevSlide();
          }
        },
        stockFor(size = this.size, color = this.color) {
          if (!size || !color) return null;
          const variant = this.variants.find((item) => item.color === color && item.size === size);
          if (variant) return Number(variant.stock);
          if (this.variants.length > 0) return 0;
          return this.fallbackStock === null ? null : Number(this.fallbackStock);
        },
        isAvailable(size = this.size, color = this.color) {
          if (!size) return false;
          if (!color) return this.variants.some((item) => item.size === size && Number(item.stock) > 0);
          const stock = this.stockFor(size, color);
          return stock === null || stock > 0;
        },
        chooseColor(color) {
          this.color = color;
          this.size = null;
          this.quantity = 1;
          this.added = false;
          this.variantNotice = '';
          const colorImage = this.colors.find((item) => item.name === color)?.image || this.fallbackImage;
          this.jumpToPath(colorImage);
        },
        chooseSize(size) {
          this.size = size;
          this.quantity = 1;
          this.added = false;
          this.variantNotice = '';
        },
        resetChoices() {
          this.color = null;
          this.size = null;
          this.quantity = 1;
          this.goToSlide(0);
          this.added = false;
          this.variantNotice = '';
        },
        canAdd() {
          return Boolean(this.color && this.size && this.isAvailable());
        },
        maxQuantity() {
          const stock = this.stockFor();
          return stock === null ? 20 : Math.min(20, stock);
        },
        stockText() {
          if (!this.color && !this.size) return 'Pilih warna dan ukuran';
          if (!this.color || !this.size) return 'Lengkapi varian';
          const stock = this.stockFor();
          if (stock === null) return @js($product->stock_label);
          if (stock <= 0 && this.isPreorder) return 'Pre-order';
          if (stock <= 0) return 'Sold Out';
          return `${stock} tersedia`;
        },
        async addToCart() {
          if (!this.canAdd()) return;
          this.adding = true;
          this.variantNotice = '';

          try {
            const response = await fetch(@js(route('shop.variant.validate', $product)), {
              method: 'POST',
              credentials: 'same-origin',
              headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content ?? '',
              },
              body: JSON.stringify({ size: this.size, color: this.color, quantity: this.quantity }),
            });
            const payload = await response.json();

            if (!response.ok) {
              this.variantNotice = payload.message ?? 'Varian tidak dapat ditambahkan.';
              return;
            }

            this.$store.cart.add(payload.item, this.size, this.color, payload.quantity);
            this.quantity = payload.quantity;
            this.added = true;
          } catch {
            this.variantNotice = 'Data varian belum dapat diperiksa. Coba lagi.';
          } finally {
            this.adding = false;
          }
        }
      }"
    >
      {{-- Left Slider Gallery --}}
      <div class="border border-mist bg-paper p-2 sm:p-4 lg:sticky lg:top-28">
        <div
          class="relative aspect-square overflow-hidden bg-paper sm:aspect-[4/5]"
          role="region"
          aria-roledescription="carousel"
          aria-label="Galeri foto {{ $product->name }}"
          tabindex="0"
          x-on:keydown.left.prevent="prevSlide()"
          x-on:keydown.right.prevent="nextSlide()"
          x-on:touchstart.passive="handleTouchStart($event)"
          x-on:touchend.passive="handleTouchEnd($event)"
        >
          <template x-if="currentSlide()">
            <img
              :src="currentSlide().url"
              :alt="currentSlide().label"
              width="1200"
              height="1500"
              class="absolute inset-0 h-full w-full object-cover text-transparent transition-opacity duration-200"
              x-show="imageOk"
              x-on:load="imageOk = true"
              x-on:error="imageOk = false"
            >
          </template>
          <div x-show="!currentSlide() || !imageOk" class="absolute inset-0 grid place-items-center px-4 text-center text-xs text-stone">Foto produk belum tersedia</div>

          <template x-if="slideCount() > 1">
            <div>
              <button
                type="button"
                x-on:click="prevSlide()"
                aria-label="Foto sebelumnya"
                class="absolute left-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-[2px] border border-mist bg-surface/95 text-ink transition-colors hover:border-ink hover:bg-ink hover:text-surface"
              >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6" /></svg>
              </button>
              <button
                type="button"
                x-on:click="nextSlide()"
                aria-label="Foto berikutnya"
                class="absolute right-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-[2px] border border-mist bg-surface/95 text-ink transition-colors hover:border-ink hover:bg-ink hover:text-surface"
              >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
              </button>
              <div class="absolute bottom-3 right-3 border border-mist bg-surface/95 px-2.5 py-1 text-[0.68rem] font-semibold text-ink tabular-nums" aria-live="polite">
                <span x-text="activeSlide + 1"></span> / <span x-text="slideCount()"></span>
              </div>
            </div>
          </template>
        </div>

        <template x-if="slideCount() > 1">
          <div class="mt-3 flex gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Pilih foto produk">
            <template x-for="(slide, index) in slides" :key="slide.path">
              <button
                type="button"
                role="tab"
                :aria-selected="activeSlide === index"
                :aria-label="`Foto ${index + 1}`"
                x-on:click="goToSlide(index)"
                :class="activeSlide === index ? 'border-ink opacity-100' : 'border-mist opacity-65 hover:opacity-100'"
                class="h-16 w-16 shrink-0 overflow-hidden rounded-[2px] border bg-surface p-0.5 transition"
              >
                <img :src="slide.url" :alt="slide.label" width="64" height="64" loading="lazy" class="h-full w-full object-cover text-transparent">
              </button>
            </template>
          </div>
        </template>
      </div>

      {{-- Right Detail & Variant Selector --}}
      <div class="border border-mist bg-surface p-6 sm:p-8 lg:p-10">
        <div class="flex items-center justify-between gap-4 border-b border-mist pb-4">
          <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone">{{ $product->category }}</p>
          <span class="border border-mist px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-ink">
            {{ $isSoldOut ? 'Sold Out' : ($product->is_preorder ? 'Ready / Pre-order' : 'Ready Stock') }}
          </span>
        </div>

        <h1 class="mt-6 font-serif text-4xl leading-tight tracking-[-0.03em] sm:text-5xl">{{ $product->name }}</h1>

        @unless ($isSoldOut)
          <div class="mt-5 flex flex-wrap items-baseline gap-x-4 gap-y-2 border-b border-mist pb-6 tabular-nums">
            <p class="text-lg font-semibold @if ($isPromo) text-accent @else text-ink @endif">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            @if ($isPromo)
              <p class="text-sm text-stone line-through">Rp {{ number_format($product->compare_at_price, 0, ',', '.') }}</p>
              <span class="bg-accent px-2 py-0.5 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-paper">Promo {{ $discount }}%</span>
            @endif
          </div>
        @endunless

        <p class="mt-6 text-sm leading-7 text-stone sm:text-base">{{ $product->description }}</p>

        <dl class="mt-6 grid gap-4 border-y border-mist py-4 text-sm sm:grid-cols-2">
          <div>
            <dt class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-stone">Material</dt>
            <dd class="mt-1 font-medium text-ink">{{ $product->material }}</dd>
          </div>
          <div>
            <dt class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-stone">Ketersediaan</dt>
            <dd class="mt-1 font-medium text-ink" x-text="stockText()"></dd>
          </div>
        </dl>

        <fieldset class="mt-7">
          <div class="flex items-center justify-between gap-4">
            <legend class="text-xs font-semibold uppercase tracking-[0.16em] text-ink">Pilih warna: <span class="text-accent" x-text="color ?? 'belum dipilih'"></span></legend>
            <button type="button" x-show="color || size" x-on:click="resetChoices()" class="text-xs font-semibold text-stone underline-offset-4 hover:text-accent hover:underline">Reset</button>
          </div>
          <div class="mt-3 grid grid-cols-2 gap-2.5 sm:flex sm:flex-wrap">
            @foreach ($colors as $color)
              <button
                type="button"
                x-on:click="chooseColor(@js($color['name']))"
                :aria-pressed="color === @js($color['name'])"
                :class="color === @js($color['name']) ? 'border-ink bg-ink text-surface' : 'border-mist bg-surface text-ink hover:border-ink'"
                class="inline-flex min-h-11 items-center justify-center gap-2.5 rounded-[2px] border px-4 py-2.5 text-xs font-medium transition-colors"
              >
                <span class="h-3.5 w-3.5 rounded-full border border-ink/20" style="background-color: {{ $color['hex'] }}"></span>
                {{ $color['name'] }}
              </button>
            @endforeach
          </div>
        </fieldset>

        <fieldset class="mt-6">
          <legend class="text-xs font-semibold uppercase tracking-[0.16em] text-ink">Pilih ukuran</legend>
          <div class="mt-3 grid grid-cols-4 gap-2 sm:flex sm:flex-wrap">
            @foreach ($sizes as $size)
              <button
                type="button"
                x-on:click="chooseSize(@js($size))"
                :disabled="!isAvailable(@js($size), color)"
                :class="size === @js($size) ? 'border-ink bg-ink text-surface' : 'border-mist bg-surface text-ink hover:border-ink'"
                class="min-h-11 min-w-12 rounded-[2px] border px-3.5 text-xs font-semibold transition-colors disabled:border-mist disabled:bg-paper disabled:text-stone/45"
              >{{ $size }}</button>
            @endforeach
          </div>
        </fieldset>

        @unless ($isSoldOut)
          <div class="mt-7 flex items-center justify-between gap-4 border-t border-mist pt-6">
            <span class="text-xs font-semibold uppercase tracking-[0.16em] text-ink">Jumlah</span>
            <div class="inline-grid grid-cols-[2.75rem_3rem_2.75rem] border border-mist bg-surface">
              <button type="button" class="grid h-11 place-items-center text-base transition-colors hover:bg-paper disabled:opacity-30" :disabled="quantity <= 1" x-on:click="quantity--; added = false" aria-label="Kurangi jumlah">&minus;</button>
              <span class="grid h-11 place-items-center border-x border-mist text-sm font-semibold tabular-nums" x-text="quantity"></span>
              <button type="button" class="grid h-11 place-items-center text-base transition-colors hover:bg-paper disabled:opacity-30" :disabled="!canAdd() || quantity >= maxQuantity()" x-on:click="quantity++; added = false" aria-label="Tambah jumlah">+</button>
            </div>
          </div>

          <button
            type="button"
            class="btn btn-accent mt-5 w-full py-3.5 disabled:opacity-45"
            :disabled="!canAdd() || adding"
            x-on:click="addToCart()"
            x-text="adding ? 'Memeriksa...' : (!color || !size ? 'Pilih warna dan ukuran' : (!isAvailable() ? (isPreorder ? 'Pre-order' : 'Sold Out') : (added ? 'Ditambahkan ke keranjang' : 'Tambah ke keranjang')))"
          >Tambah ke keranjang</button>
          <p x-show="variantNotice" x-cloak x-text="variantNotice" class="mt-3 text-center text-sm font-medium text-accent" role="alert"></p>
        @endunless
      </div>
    </div>
  </section>
</x-layouts.app>
