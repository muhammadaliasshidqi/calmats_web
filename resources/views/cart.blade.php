<x-layouts.app title="Cart, CALMATS">
  <section
    class="mx-auto min-h-[70vh] max-w-[1440px] px-4 py-10 sm:px-6 sm:py-14 lg:px-12 lg:py-16"
    x-data="cartPage(@js($whatsappUrl), @js(auth()->check() ? ['name' => auth()->user()->name, 'email' => auth()->user()->email] : []))"
  >
    <header class="flex flex-col gap-6 border-b border-mist pb-8 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <a href="{{ route('shop') }}" class="inline-flex min-h-11 items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-stone transition-colors hover:text-accent">
          <span aria-hidden="true">&larr;</span>
          Lanjut belanja
        </a>
        <h1 class="mt-3 font-serif text-4xl tracking-[-0.03em] text-ink sm:text-6xl">Keranjang belanja</h1>
        <p class="mt-3 max-w-xl text-sm leading-6 text-stone">Periksa produk dan lengkapi data pemesan sebelum melanjutkan melalui WhatsApp.</p>
      </div>

      <div class="flex items-center gap-4 text-sm sm:pb-1 sm:text-right">
        <div>
          <p class="font-semibold tabular-nums"><span x-text="$store.cart.count">0</span> item</p>
          @auth
            <p class="mt-0.5 text-xs text-accent">Tersinkron ke akun</p>
          @else
            <p class="mt-0.5 text-xs text-stone">Tersimpan di browser</p>
          @endauth
        </div>
        <span class="grid h-11 w-11 place-items-center border border-mist bg-paper text-ink" aria-hidden="true">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M5 8h14l-1 12H6L5 8Zm4 0a3 3 0 0 1 6 0"/></svg>
        </span>
      </div>
    </header>

    <div x-show="$store.cart.items.length === 0" class="mt-10 grid overflow-hidden border border-mist bg-paper md:grid-cols-12">
      <div class="flex flex-col justify-center px-6 py-14 sm:px-12 md:col-span-7 lg:px-16">
        <p class="eyebrow">Keranjang kosong</p>
        <h2 class="mt-4 max-w-xl font-serif text-4xl leading-tight tracking-[-0.03em] text-ink sm:text-5xl">Temukan pilihan yang terasa tepat.</h2>
        <p class="mt-5 max-w-md text-sm leading-7 text-stone">Jelajahi koleksi CALMATS, pilih warna dan ukuran, lalu produkmu akan tersimpan di sini.</p>
        <a href="{{ route('shop') }}" class="btn btn-accent mt-8 w-fit">Lihat koleksi</a>
      </div>
      <div class="relative min-h-[320px] border-t border-mist md:col-span-5 md:border-l md:border-t-0">
        <x-img class="h-full min-h-[320px] w-full" :priority="true" src="images/calmats/collection-01/oversized-tee-front.jpg" alt="Kaus oversized CALMATS tampak depan" label="Foto editorial belum tersedia" />
      </div>
    </div>

    <div x-show="$store.cart.items.length > 0" x-cloak class="mt-10 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_25rem] lg:gap-10">
      <section class="border border-mist bg-surface" aria-labelledby="cart-items-heading">
        <div class="border-b border-mist px-5 py-4 sm:px-7">
          <p class="eyebrow">Pilihanmu</p>
          <h2 id="cart-items-heading" class="mt-1 font-serif text-2xl sm:text-3xl">Produk di keranjang</h2>
        </div>

        <div class="divide-y divide-mist">
          <template x-for="item in $store.cart.items" :key="`${item.slug}-${item.color}-${item.size}`">
            <article class="grid grid-cols-[5.5rem_minmax(0,1fr)] gap-4 p-5 sm:grid-cols-[7.5rem_minmax(0,1fr)_auto] sm:gap-6 sm:p-6">
              <a :href="`{{ url('/shop') }}/${item.slug}`" class="relative grid aspect-square place-items-center overflow-hidden border border-mist bg-paper text-center text-[10px] font-semibold uppercase tracking-[0.16em] text-stone">
                <template x-if="item.image">
                  <img :src="imageUrl(item.image)" :alt="item.name" class="absolute inset-0 h-full w-full object-cover">
                </template>
                <span x-show="!item.image">CALMATS</span>
              </a>

              <div class="min-w-0">
                <p class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-accent" x-text="`${item.color} / ${item.size}`"></p>
                <a :href="`{{ url('/shop') }}/${item.slug}`" class="mt-1.5 block break-words text-sm font-semibold uppercase tracking-[0.08em] text-ink transition-colors hover:text-accent sm:text-base" x-text="item.name"></a>
                <p class="mt-1.5 text-xs text-stone tabular-nums" x-text="`${format(item.price)} / item`"></p>

                <div class="mt-4 flex flex-wrap items-center gap-4">
                  <div class="inline-grid grid-cols-[2.75rem_3rem_2.75rem] items-center border border-mist bg-surface" role="group" :aria-label="`Jumlah ${item.name}`">
                    <button
                      type="button"
                      class="grid h-11 place-items-center text-base transition-colors hover:bg-paper disabled:opacity-30"
                      :aria-label="`Kurangi jumlah ${item.name}`"
                      x-on:click="item.quantity === 1 ? (confirm(`Hapus ${item.name} dari keranjang?`) && $store.cart.remove(item.slug, item.size, item.color)) : $store.cart.update(item.slug, item.size, item.color, item.quantity - 1)"
                    >&minus;</button>
                    <input
                      :id="`qty-${item.slug}-${item.color}-${item.size}`"
                      type="number"
                      min="1"
                      :max="item.stock ?? 20"
                      :value="item.quantity"
                      :aria-label="`Jumlah ${item.name}`"
                      x-on:change="$store.cart.update(item.slug, item.size, item.color, $event.target.value); $event.target.value = item.quantity"
                      class="h-11 w-full border-x border-y-0 border-mist bg-transparent p-0 text-center text-xs font-semibold tabular-nums outline-none"
                    >
                    <button
                      type="button"
                      class="grid h-11 place-items-center text-base transition-colors hover:bg-paper disabled:opacity-30"
                      :disabled="item.quantity >= (item.stock ?? 20)"
                      :aria-label="`Tambah jumlah ${item.name}`"
                      x-on:click="$store.cart.update(item.slug, item.size, item.color, item.quantity + 1)"
                    >+</button>
                  </div>

                  <button
                    type="button"
                    x-on:click="if (confirm(`Hapus ${item.name} dari keranjang?`)) $store.cart.remove(item.slug, item.size, item.color)"
                    class="inline-flex min-h-11 items-center gap-2 px-1 text-xs font-semibold uppercase tracking-[0.12em] text-stone transition-colors hover:text-accent"
                  >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m-8 0 1 13h8l1-13M10 11v5m4-5v5"/></svg>
                    Hapus
                  </button>
                </div>
              </div>

              <div class="col-start-2 flex items-end justify-between gap-4 sm:col-start-3 sm:flex-col sm:items-end sm:text-right">
                <p class="text-xs uppercase tracking-[0.12em] text-stone sm:hidden">Total</p>
                <p class="whitespace-nowrap text-sm font-semibold tabular-nums" x-text="format(item.price * item.quantity)"></p>
                <p x-show="item.stock !== null && item.stock !== undefined" class="hidden text-xs text-stone tabular-nums sm:block"><span x-text="item.stock"></span> stok tersedia</p>
              </div>
            </article>
          </template>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-mist bg-paper px-5 py-4 text-xs sm:px-7">
          <a href="{{ route('shop') }}" class="inline-flex min-h-11 items-center font-semibold uppercase tracking-[0.12em] text-ink transition-colors hover:text-accent">&larr; Tambah produk lain</a>
          <p class="text-stone">Harga pengiriman dikonfirmasi melalui WhatsApp.</p>
        </div>
      </section>

      <aside class="h-fit border border-ink bg-ink p-6 text-surface sm:p-8 lg:sticky lg:top-28">
        <div class="flex items-start justify-between gap-5">
          <div>
            <p class="text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-paper/65">Ringkasan pesanan</p>
            <h2 class="mt-2 font-serif text-3xl">Checkout</h2>
          </div>
          <span class="text-xs uppercase tracking-[0.14em] text-paper/65 tabular-nums"><span x-text="$store.cart.count"></span> item</span>
        </div>

        <dl class="mt-6 space-y-3 text-sm tabular-nums">
          <div class="flex justify-between gap-5"><dt class="text-paper/70">Subtotal</dt><dd x-text="format($store.cart.total)"></dd></div>
          <div class="flex justify-between gap-5"><dt class="text-paper/70">Pengiriman</dt><dd class="text-right">Dikonfirmasi nanti</dd></div>
          <div class="flex justify-between gap-5 border-t border-paper/20 pt-4 text-base font-semibold"><dt>Total sementara</dt><dd x-text="format($store.cart.total)"></dd></div>
        </dl>

        <form class="mt-6 border-t border-paper/20 pt-6" x-on:submit.prevent="handoff">
          <div>
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-paper/70">Data pemesan</p>
            <p class="mt-1.5 text-xs leading-5 text-paper/65">Digunakan untuk konfirmasi pesanan dan pengiriman.</p>
          </div>

          <div class="mt-5 space-y-4">
            <label class="block">
              <span class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-paper/85">Nama lengkap</span>
              <input x-model.trim="customer.name" required type="text" autocomplete="name" placeholder="Nama penerima" class="h-11 w-full rounded-[2px] border border-paper/25 bg-paper/10 px-3.5 text-sm text-paper placeholder:text-paper/45 focus:border-paper/70">
            </label>
            <label class="block">
              <span class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-paper/85">Nomor WhatsApp</span>
              <input x-model.trim="customer.phone" required type="tel" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" class="h-11 w-full rounded-[2px] border border-paper/25 bg-paper/10 px-3.5 text-sm text-paper placeholder:text-paper/45 focus:border-paper/70">
            </label>
            <label class="block">
              <span class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-paper/85">Alamat pengiriman</span>
              <textarea x-model.trim="customer.address" required rows="3" autocomplete="street-address" placeholder="Alamat lengkap dan kode pos" class="w-full resize-none rounded-[2px] border border-paper/25 bg-paper/10 px-3.5 py-2.5 text-sm text-paper placeholder:text-paper/45 focus:border-paper/70"></textarea>
            </label>
          </div>

          <button type="submit" class="btn btn-accent mt-6 w-full disabled:cursor-wait disabled:opacity-60" :disabled="validating">
            <span x-text="validating ? 'Memeriksa harga & stok...' : @js($whatsappUrl ? 'Pesan via WhatsApp' : 'Salin ringkasan pesanan')"></span>
          </button>
          <p class="mt-4 text-xs leading-5 text-paper/65">Kamu masih dapat memeriksa isi pesan sebelum mengirimkannya kepada admin CALMATS.</p>
          <p x-show="handoffNotice" x-cloak x-text="handoffNotice" class="mt-4 border border-paper/20 bg-paper/10 px-4 py-3 text-xs leading-5 text-paper" role="status"></p>
          <button x-show="canRetryWhatsapp" x-cloak type="button" x-on:click="handoff()" class="mt-3 min-h-11 w-full text-center text-xs font-semibold uppercase tracking-[0.12em] text-paper underline underline-offset-4">Coba buka WhatsApp lagi</button>
        </form>
      </aside>
    </div>
  </section>
</x-layouts.app>
