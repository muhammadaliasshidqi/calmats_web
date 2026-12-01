@php
  $links = [
    'Catalog' => ['route' => 'shop', 'active' => 'shop*'],
    'Community' => ['route' => 'community', 'active' => 'community*'],
    'About' => ['route' => 'about', 'active' => 'about*'],
  ];
@endphp
<header
  x-data="{
    open: false,
    close() {
      this.open = false;
      this.$nextTick(() => this.$refs.menuTrigger?.focus());
    }
  }"
  x-on:keydown.escape.window="if (open) close()"
  class="sticky top-0 z-50 border-b border-mist bg-surface"
>
  <nav class="mx-auto flex h-14 max-w-[1440px] items-center justify-between px-4 sm:px-6 lg:grid lg:h-[86px] lg:grid-cols-[1fr_auto_1fr] lg:px-12" aria-label="Navigasi utama">
    {{-- Mobile: hamburger + brand --}}
    <div class="flex items-center gap-2 lg:gap-3">
      <button
        x-ref="menuTrigger"
        type="button"
        class="-ml-2 grid h-11 w-11 place-items-center text-ink transition-colors hover:text-accent lg:hidden"
        x-on:click="open = true"
        :aria-expanded="open"
        aria-controls="mobile-nav-drawer"
        aria-label="Buka menu navigasi"
      >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M3 6h18M3 12h18M3 18h18" />
        </svg>
      </button>

      <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-2.5 text-ink transition-colors hover:text-accent" aria-label="CALMATS, ke Home">
        <img src="{{ asset('images/Logo.png') }}" alt="" class="h-8 w-8 object-contain lg:h-10 lg:w-10" width="40" height="40">
        <span class="font-serif text-2xl tracking-[-0.03em] lg:text-[1.85rem]">Calmats</span>
      </a>
    </div>

    {{-- Desktop center links --}}
    <ul class="hidden items-center justify-center gap-6 lg:flex xl:gap-9">
      @foreach ($links as $label => $item)
        <li>
          <a
            href="{{ route($item['route']) }}"
            @class(['nav-link', 'nav-link-active' => request()->routeIs($item['active'])])
          >{{ $label }}</a>
        </li>
      @endforeach
    </ul>

    {{-- Right utilities --}}
    <div class="flex items-center justify-end gap-2 sm:gap-5">
      <span class="hidden items-center gap-1.5 text-[0.72rem] font-medium uppercase tracking-[0.14em] text-stone xl:inline-flex" aria-label="Mata uang Rupiah Indonesia">
        <span class="inline-block h-3 w-4 overflow-hidden rounded-[1px] border border-ink/15" aria-hidden="true">
          <span class="block h-1/2 w-full bg-[#b91c1c]"></span>
          <span class="block h-1/2 w-full bg-white"></span>
        </span>
        IDR
      </span>

      <a
        href="{{ route('cart') }}"
        @class([
          'relative inline-flex min-h-11 items-center gap-2 px-2 text-[0.72rem] font-semibold uppercase tracking-[0.16em] text-ink transition-colors hover:text-accent',
          'text-accent' => request()->routeIs('cart'),
        ])
        aria-label="Keranjang belanja"
      >
        <span class="hidden sm:inline">Cart</span>
        <svg class="h-5 w-5 sm:h-4 sm:w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M5 8h14l-1 12H6L5 8Zm4 0a3 3 0 0 1 6 0" />
        </svg>
        <span class="grid h-4 min-w-4 place-items-center rounded-full bg-accent px-1 text-[10px] font-semibold leading-none text-paper tabular-nums" x-text="$store.cart.count">0</span>
      </a>

      @auth
        <a
          href="{{ route('profile') }}"
          @class([
            'inline-flex h-11 w-11 items-center justify-center text-ink transition-colors hover:text-accent sm:w-auto sm:gap-2 sm:px-2',
            'text-accent' => request()->routeIs('profile'),
          ])
          aria-label="Profil akun"
        >
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="8" r="4" />
            <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6" />
          </svg>
          <span class="hidden text-[0.72rem] font-semibold uppercase tracking-[0.16em] lg:inline">Profile</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
          @csrf
          <button type="submit" class="nav-link px-1 text-stone hover:text-accent">Logout</button>
        </form>
      @else
        <a
          href="{{ route('login') }}"
          class="inline-flex h-11 w-11 items-center justify-center text-ink transition-colors hover:text-accent sm:w-auto sm:gap-2 sm:px-2"
          aria-label="Masuk ke akun"
        >
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="8" r="4" />
            <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6" />
          </svg>
          <span class="hidden text-[0.72rem] font-semibold uppercase tracking-[0.16em] lg:inline">Login</span>
        </a>
      @endauth
    </div>
  </nav>

  {{-- Mobile slide-over drawer --}}
  <div
    id="mobile-nav-drawer"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 lg:hidden"
    role="dialog"
    aria-modal="true"
    aria-label="Menu navigasi"
  >
    <div
      x-show="open"
      x-transition.opacity.duration.200ms
      class="fixed inset-0 bg-ink/45"
      x-on:click="close()"
      aria-hidden="true"
    ></div>

    <div
      x-show="open"
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="-translate-x-full"
      x-transition:enter-end="translate-x-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="translate-x-0"
      x-transition:leave-end="-translate-x-full"
      class="relative flex h-dvh w-[84vw] max-w-[330px] flex-col bg-surface shadow-xl"
    >
      <div class="flex h-14 items-center justify-between border-b border-mist px-5">
        <span class="font-serif text-xl tracking-[-0.02em] text-ink">CALMATS</span>
        <button
          type="button"
          class="-mr-2 grid h-11 w-11 place-items-center text-ink transition-colors hover:text-accent"
          x-on:click="close()"
          aria-label="Tutup menu"
        >
          <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6 6l12 12M18 6 6 18" />
          </svg>
        </button>
      </div>

      <ul class="flex-1 overflow-y-auto px-6 py-4">
        @foreach ($links as $label => $item)
          <li class="border-b border-mist">
            <a
              href="{{ route($item['route']) }}"
              @class([
                'flex min-h-14 items-center justify-between text-base font-semibold uppercase tracking-[0.16em] transition-colors hover:text-accent',
                'text-accent' => request()->routeIs($item['active']),
                'text-ink' => ! request()->routeIs($item['active']),
              ])
            >
              <span>{{ $label }}</span>
              @if (request()->routeIs($item['active']))
                <span class="text-xs font-medium text-accent">Aktif</span>
              @endif
            </a>
          </li>
        @endforeach

        <li class="border-b border-mist">
          <a href="{{ route('cart') }}" class="flex min-h-14 items-center justify-between text-base font-semibold uppercase tracking-[0.16em] text-ink transition-colors hover:text-accent">
            <span>Cart</span>
            <span class="text-xs font-medium text-stone tabular-nums" x-text="`${$store.cart.count} item`">0 item</span>
          </a>
        </li>

        @auth
          <li class="border-b border-mist">
            <a href="{{ route('profile') }}" class="flex min-h-14 items-center text-base font-semibold uppercase tracking-[0.16em] text-ink transition-colors hover:text-accent">Profile</a>
          </li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="flex min-h-14 w-full items-center text-left text-base font-semibold uppercase tracking-[0.16em] text-stone transition-colors hover:text-accent">Logout</button>
            </form>
          </li>
        @else
          <li>
            <a href="{{ route('login') }}" class="flex min-h-14 items-center text-base font-semibold uppercase tracking-[0.16em] text-ink transition-colors hover:text-accent">Login</a>
          </li>
        @endauth
      </ul>

      <div class="border-t border-mist px-6 py-4 text-xs uppercase tracking-[0.14em] text-stone">
        CALMATS &middot; Jakarta, Indonesia
      </div>
    </div>
  </div>
</header>
