@props([
  'title',
  'eyebrow',
  'heading',
  'description',
  'quote' => 'Quiet confidence, built for every movement.',
  'simple' => false,
])

<x-layouts.app :title="$title.', CALMATS'">
  <section @class([
    'relative mx-auto min-h-[72vh] px-4 py-14 sm:px-6 lg:px-12 lg:py-20',
    'grid max-w-6xl lg:grid-cols-2' => ! $simple,
    'flex max-w-xl items-center justify-center' => $simple,
  ])>
    @unless ($simple)
      <div class="hidden border border-mist border-r-0 bg-ink lg:block" aria-hidden="true"></div>
    @endunless

    <div @class([
      'w-full border border-mist bg-paper p-7 sm:p-11',
    ])>
      <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-3 transition-colors hover:text-accent" aria-label="CALMATS, kembali ke Home">
        <img src="{{ asset('images/Logo.png') }}" alt="" class="h-10 w-10 object-contain" width="40" height="40">
        <span class="font-serif text-2xl tracking-[-0.03em]">Calmats</span>
      </a>
      <p class="eyebrow">{{ $eyebrow }}</p>
      <h1 class="mt-3 font-serif text-4xl tracking-[-0.025em] text-ink sm:text-5xl">{{ $heading }}</h1>
      <p class="mt-3 text-sm text-stone">{{ $description }}</p>

      {{ $slot }}
    </div>
  </section>
</x-layouts.app>
