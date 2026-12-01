@php
  $whatsappUrl = \App\Models\SiteSetting::whatsappUrl();
  $instagramUrl = config('calmats.instagram_url');
  $tiktokUrl = config('calmats.tiktok_url');
  $email = config('calmats.email');
@endphp
<footer class="border-t border-mist bg-paper">
  <div class="mx-auto grid max-w-[1440px] items-center gap-8 px-4 py-10 sm:grid-cols-2 sm:px-6 lg:grid-cols-3 lg:px-12">
    <div>
      <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-3 transition-colors hover:text-accent">
        <img src="{{ asset('images/Logo.png') }}" alt="" class="h-9 w-9 object-contain" width="36" height="36" loading="lazy">
        <span class="font-serif text-2xl tracking-[-0.03em]">Calmats</span>
      </a>
    </div>

    <nav aria-label="Navigasi footer" class="sm:text-right lg:text-center">
      <ul class="flex flex-wrap gap-x-6 gap-y-2 text-xs font-medium uppercase tracking-[0.14em] sm:justify-end lg:justify-center">
        <li><a href="{{ route('shop') }}" class="inline-flex min-h-11 items-center transition-colors hover:text-accent">Catalog</a></li>
        <li><a href="{{ route('community') }}" class="inline-flex min-h-11 items-center transition-colors hover:text-accent">Community</a></li>
        <li><a href="{{ route('about') }}" class="inline-flex min-h-11 items-center transition-colors hover:text-accent">About</a></li>
      </ul>
    </nav>

    <div class="sm:col-span-2 sm:text-right lg:col-span-1">
      <ul class="flex flex-wrap gap-x-6 gap-y-2 text-xs font-medium uppercase tracking-[0.14em] sm:justify-end">
        @if ($whatsappUrl)
          @php
            $waSeparator = str_contains($whatsappUrl, '?') ? '&' : '?';
          @endphp
          <li><a href="{{ $whatsappUrl.$waSeparator }}text=Halo%20CALMATS%2C%20saya%20ingin%20bertanya." target="_blank" rel="noopener" class="inline-flex min-h-11 items-center transition-colors hover:text-accent">WhatsApp</a></li>
        @endif
        @if ($instagramUrl)
          <li><a href="{{ $instagramUrl }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center transition-colors hover:text-accent">Instagram</a></li>
        @endif
        @if ($tiktokUrl)
          <li><a href="{{ $tiktokUrl }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center transition-colors hover:text-accent">TikTok</a></li>
        @endif
        @if ($email)
          <li><a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center transition-colors hover:text-accent">Email</a></li>
        @endif
      </ul>
    </div>
  </div>
  <p class="border-t border-mist px-4 py-4 text-center text-[0.68rem] uppercase tracking-[0.16em] text-stone">&copy; {{ date('Y') }} CALMATS</p>
</footer>
