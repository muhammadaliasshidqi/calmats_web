<section class="border-t border-mist bg-paper">
  <div class="mx-auto max-w-[1440px] px-4 py-16 sm:px-6 sm:py-20 lg:px-12 lg:py-24">
    <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
      <div class="lg:col-span-4">
        <p class="eyebrow">People &amp; Culture</p>
        <h2 class="mt-2 font-serif text-4xl tracking-[-0.03em] sm:text-5xl">Community</h2>
        <p class="mt-4 max-w-xs text-sm leading-6 text-stone">Ruang untuk orang-orang yang memakai CALMATS dengan caranya sendiri, berbagi gaya, proses, dan cerita.</p>
        <a href="{{ route('community') }}" class="link-line mt-6">Explore community</a>
      </div>
      <div class="reveal grid grid-cols-3 gap-2.5 sm:gap-4 lg:col-span-8">
        @foreach ([
          ['images/calmats/collection-01/community-work-01.jpg', 'Proses kreatif komunitas CALMATS'],
          ['images/calmats/collection-01/night-ride.jpg', 'CALMATS dalam perjalanan malam kota'],
          ['images/calmats/collection-01/community-stairs.jpg', 'Gaya CALMATS di ruang urban'],
        ] as $i => [$image, $alt])
          <div class="border border-ink/8 bg-surface p-1.5">
            <x-img class="aspect-[3/4]" :src="$image" :alt="$alt" label="Foto komunitas {{ $i + 1 }} belum tersedia" />
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<section class="border-t border-mist bg-surface px-4 py-16 text-center sm:px-6 sm:py-20 lg:px-12">
  <p class="mx-auto mb-4 h-px w-10 bg-accent"></p>
  <h2 class="font-serif text-3xl tracking-[-0.025em] sm:text-5xl">About CALMATS</h2>
  <p class="mx-auto mt-4 max-w-xl text-xs font-medium uppercase leading-6 tracking-[0.18em] text-stone">Indonesian streetwear rooted in culture, craft, and contemporary expression.</p>
  <a href="{{ route('about') }}" class="link-line mt-6">Our story</a>
</section>
