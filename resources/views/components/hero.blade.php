<section class="relative w-full overflow-hidden bg-[#191613]">
  <h1 class="sr-only">CALMATS, Koleksi Streetwear Minimalis Indonesia</h1>

  <div class="relative h-[calc(100dvh-56px)] min-h-[500px] max-h-[820px] w-full lg:h-[calc(100dvh-86px)]">
    <img
      src="{{ asset('images/calmats/hero-prototype.webp') }}"
      alt="Koleksi denim CALMATS dikenakan dalam potret editorial"
      width="1747"
      height="1168"
      fetchpriority="high"
      class="h-full w-full object-cover object-center"
    >
    <div class="pointer-events-none absolute inset-0 bg-ink/25" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-ink/75 via-ink/30 to-transparent" aria-hidden="true"></div>

    <div class="absolute inset-0 flex items-center justify-center px-5">
      <a
        href="{{ route('shop') }}"
        class="btn min-h-11 bg-ink px-8 text-surface transition-colors duration-200 hover:bg-accent hover:text-paper"
      >
        Shop Here
      </a>
    </div>

    <div class="pointer-events-none absolute inset-x-0 bottom-0 flex items-center justify-between px-5 py-4 text-[0.65rem] font-medium uppercase tracking-[0.2em] text-paper/85 sm:px-8 lg:px-12">
      <span>Collection 01</span>
      <span class="hidden sm:inline">Jakarta, Indonesia</span>
    </div>
  </div>
</section>
