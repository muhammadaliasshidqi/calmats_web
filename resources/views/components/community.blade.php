<section class="border-t border-mist bg-paper">
  <div class="mx-auto max-w-[1440px] px-4 py-14 sm:px-6 sm:py-20 lg:px-12 lg:py-24">
    <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
      <div class="lg:col-span-4">
        <h2 class="font-serif text-4xl tracking-[-0.03em] sm:text-5xl">Community</h2>
        <p class="mt-3 max-w-xs text-sm leading-6 text-stone">Gaya, proses, dan cerita pemakai CALMATS.</p>
        <a href="{{ route('community') }}" class="link-line mt-5">Explore community</a>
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

<section class="border-t border-mist bg-surface px-4 py-14 text-center sm:px-6 sm:py-20 lg:px-12">
  <h2 class="font-serif text-3xl tracking-[-0.025em] sm:text-5xl">About CALMATS</h2>
  <a href="{{ route('about') }}" class="link-line mt-5">Our story</a>
</section>
