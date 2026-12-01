<x-layouts.app title="Community, CALMATS">
  <section class="mx-auto max-w-[1440px] px-4 pb-24 pt-8 sm:px-6 lg:px-12 lg:pt-12">
    <header class="flex flex-wrap items-end justify-between gap-4 border-b border-mist pb-6">
      <h1 class="font-serif text-4xl tracking-[-0.03em] text-ink sm:text-5xl">Community</h1>
      <a href="#share" class="btn btn-solid">Upload photo</a>
    </header>

    {{-- Community Photos Feed --}}
    <section id="feed" class="mt-8">
      @if ($communityPosts->isNotEmpty())
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          @foreach ($communityPosts as $post)
            <article class="border border-mist bg-paper">
              <div class="relative aspect-[4/5] overflow-hidden bg-surface" x-data="{ ok: true }">
                <img
                  src="{{ asset('storage/'.$post->image) }}"
                  alt="Foto komunitas CALMATS {{ $loop->iteration }}"
                  width="900"
                  height="1125"
                  @if ($loop->index < 3) fetchpriority="high" @else loading="lazy" @endif
                  x-show="ok"
                  x-on:error="ok = false"
                  class="h-full w-full object-cover text-transparent"
                >
                <div x-show="!ok" x-cloak class="absolute inset-0 grid place-items-center px-4 text-center text-xs text-stone">Foto belum tersedia</div>
              </div>
            </article>
          @endforeach
        </div>
      @else
        <div class="border border-dashed border-mist bg-paper/50 px-6 py-16 text-center">
          <p class="font-serif text-2xl italic text-ink">Belum ada kiriman komunitas.</p>
        </div>
      @endif
    </section>

    {{-- Upload Form --}}
    <section id="share" class="mt-14 grid gap-8 border border-mist bg-paper p-6 sm:p-10 lg:mt-16 lg:grid-cols-12 lg:p-12">
      <div class="lg:col-span-5">
        <h2 class="font-serif text-4xl tracking-[-0.03em] text-ink sm:text-5xl">Share your photo.</h2>
        <p class="mt-3 max-w-sm text-sm text-stone">Kiriman diperiksa admin sebelum tayang.</p>
      </div>

      <div class="lg:col-span-7">
        @auth
          <form method="POST" action="{{ route('community.store') }}" enctype="multipart/form-data" class="space-y-5" x-data="{ preview: null, fileName: '' }">
            @csrf
            <div>
              <label for="community-image" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink">Foto</label>
              <label for="community-image" class="mt-2 flex min-h-44 items-center justify-center overflow-hidden rounded-[2px] border border-dashed border-ink/30 bg-surface text-center transition-colors hover:border-accent">
                <img x-show="preview" x-cloak :src="preview" alt="Preview foto komunitas" class="h-64 w-full object-cover">
                <span x-show="!preview" class="px-6 py-10">
                  <span class="block font-serif text-2xl italic text-ink">Pilih foto</span>
                  <span class="mt-2 block text-xs text-stone">JPG, PNG, atau WebP, maks. 5 MB</span>
                </span>
              </label>
              <input id="community-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required class="sr-only" x-on:change="const file = $event.target.files[0]; if (preview) URL.revokeObjectURL(preview); preview = file ? URL.createObjectURL(file) : null; fileName = file?.name ?? ''">
              <p x-show="fileName" x-cloak x-text="fileName" class="mt-2 break-all text-xs text-stone"></p>
              @error('image')<p class="mt-2 text-sm text-accent" role="alert">{{ $message }}</p>@enderror
            </div>

            <div x-data="{ caption: @js(old('caption', '')) }">
              <div class="flex items-center justify-between gap-4">
                <label for="community-caption" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink">Caption</label>
                <span class="text-xs text-stone tabular-nums"><span x-text="caption.length"></span>/500</span>
              </div>
              <textarea id="community-caption" name="caption" x-model="caption" maxlength="500" rows="4" required placeholder="Ceritakan momenmu..." class="mt-2 w-full rounded-[2px] border border-mist bg-surface px-4 py-3 text-sm text-ink placeholder:text-stone/70 focus:border-accent">{{ old('caption') }}</textarea>
              @error('caption')<p class="mt-2 text-sm text-accent" role="alert">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-accent w-full sm:w-auto">Kirim</button>
          </form>
        @else
          <div class="border border-mist bg-surface p-6 sm:p-8">
            <h3 class="font-serif text-3xl italic text-ink">Masuk untuk berbagi.</h3>
            <a href="{{ route('login') }}" class="btn btn-solid mt-5">Login</a>
          </div>
        @endauth
      </div>
    </section>

    {{-- User Submissions Status --}}
    @auth
      @if ($mySubmissions->isNotEmpty())
        <section class="mt-14 border-t border-mist pt-10">
          <div class="border-b border-mist pb-4">
            <h2 class="font-serif text-3xl tracking-[-0.025em]">Kiriman saya</h2>
          </div>
          <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($mySubmissions as $submission)
              <article class="overflow-hidden border border-mist bg-paper">
                <div class="relative aspect-[4/3] overflow-hidden bg-surface" x-data="{ ok: true }">
                  <img
                    src="{{ asset('storage/'.$submission->image) }}"
                    alt="Kiriman komunitas milikmu"
                    width="800"
                    height="600"
                    loading="lazy"
                    x-show="ok"
                    x-on:error="ok = false"
                    class="h-full w-full object-cover text-transparent"
                  >
                  <div x-show="!ok" x-cloak class="absolute inset-0 grid place-items-center px-4 text-center text-xs text-stone">Foto belum tersedia</div>
                </div>
                <div class="p-5">
                  <span @class([
                    'inline-flex border px-2.5 py-1 text-[0.68rem] font-semibold uppercase tracking-[0.12em]',
                    'border-amber-800/25 bg-amber-100 text-amber-950' => $submission->status === 'pending',
                    'border-green-800/25 bg-green-100 text-green-950' => $submission->status === 'approved',
                    'border-red-800/25 bg-red-100 text-red-950' => $submission->status === 'rejected',
                  ])>
                    {{ match ($submission->status) { 'approved' => 'Disetujui', 'rejected' => 'Ditolak', default => 'Menunggu moderasi' } }}
                  </span>
                  @if ($submission->status === 'rejected' && $submission->moderation_note)
                    <p class="mt-4 border border-red-800/20 bg-red-50 px-3.5 py-2.5 text-xs leading-5 text-red-950"><strong>Catatan admin:</strong> {{ $submission->moderation_note }}</p>
                  @endif
                </div>
              </article>
            @endforeach
          </div>
        </section>
      @endif
    @endauth
  </section>
</x-layouts.app>
