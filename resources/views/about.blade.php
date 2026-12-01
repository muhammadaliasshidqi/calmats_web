<x-layouts.app title="About, CALMATS">
  {{-- FigCraft Centered Editorial About on Warm Paper --}}
  <section class="bg-paper px-5 py-24 sm:py-32 lg:px-12 lg:py-40">
    <div class="mx-auto max-w-3xl text-center">
      <p class="text-xs font-semibold uppercase tracking-[0.22em] text-stone">CALMATS &middot; INDONESIA</p>
      <h1 class="mt-6 font-serif text-5xl tracking-[-0.03em] text-ink sm:text-6xl lg:text-7xl">About Calmats</h1>
      <div class="mt-10 space-y-6 text-base leading-8 text-ink/90 sm:text-xl sm:leading-9">
        <p>Calmats memadukan elegansi dan streetwear dalam pakaian sederhana yang tetap punya karakter. Setiap koleksi membawa cerita tentang proses: keraguan, pilihan, perjuangan, dan pertumbuhan.</p>
        <p class="text-stone">Terinspirasi konsep Cupid, Calmats merayakan perasaan, arah, dan keberanian untuk memilih jalan sendiri.</p>
      </div>
    </div>
  </section>

  {{-- Architectural Visual & Point of View --}}
  <section class="border-t border-mist bg-surface px-4 py-16 sm:px-6 sm:py-24 lg:px-12">
    <div class="mx-auto grid max-w-[1440px] items-center gap-10 lg:grid-cols-12 lg:gap-16">
      <div class="lg:col-span-6">
        <x-img class="aspect-[4/5]" src="images/calmats/collection-01/flatlay-02.jpg" alt="Kaus CALMATS Elegance Built dan materi peluncuran koleksi" label="Foto proses CALMATS belum tersedia" />
      </div>
      <div class="lg:col-span-6 lg:px-6">
        <p class="eyebrow">Our point of view</p>
        <h2 class="mt-3 font-serif text-4xl tracking-[-0.025em] text-ink sm:text-5xl">Dibuat untuk menemani, bukan mendominasi.</h2>
        <div class="mt-6 space-y-4 text-sm leading-7 text-stone sm:text-base">
          <p>Kami menyukai siluet yang memberi ruang, detail yang punya alasan, dan palet yang mudah hidup bersama pemakainya.</p>
          <p>Setiap rancangan dimulai dari satu pertanyaan sederhana: apakah benda ini tetap terasa tepat ketika tren sudah bergerak pergi?</p>
        </div>
        <a href="{{ route('shop') }}" class="btn btn-solid mt-8">Lihat koleksi</a>
      </div>
    </div>
  </section>

  {{-- Brand Principles --}}
  <section class="border-t border-mist bg-paper px-4 py-16 sm:px-6 sm:py-20 lg:px-12">
    <div class="mx-auto max-w-[1440px]">
      <p class="eyebrow">Prinsip kami</p>
      <div class="mt-8 grid border-y border-mist md:grid-cols-3">
        @foreach ([
          ['01', 'Clarity', 'Bentuk yang bersih dan fungsi yang mudah dipahami.'],
          ['02', 'Character', 'Detail secukupnya untuk memberi identitas tanpa kehilangan ketenangan.'],
          ['03', 'Longevity', 'Pakaian yang dirancang untuk kembali dipakai, berkali-kali.'],
        ] as [$number, $title, $copy])
          <article class="border-b border-mist py-8 md:border-b-0 md:border-r md:px-8 md:first:pl-0 md:last:border-r-0">
            <p class="text-xs font-semibold tracking-[0.16em] text-stone tabular-nums">{{ $number }}</p>
            <h2 class="mt-4 font-serif text-3xl text-ink">{{ $title }}</h2>
            <p class="mt-3 max-w-xs text-sm leading-6 text-stone">{{ $copy }}</p>
          </article>
        @endforeach
      </div>
    </div>
  </section>
</x-layouts.app>
