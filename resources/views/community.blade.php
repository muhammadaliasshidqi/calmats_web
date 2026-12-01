<x-layouts.app title="Community, CALMATS">
  <section class="mx-auto max-w-[1440px] px-4 pb-24 pt-6 sm:px-6 lg:px-12 lg:pt-8">
    {{-- FigCraft Community Showcase --}}
    <div class="mx-auto max-w-[1256px]">
      <div class="overflow-hidden rounded-[2px] border border-mist bg-paper">
        <img
          src="{{ asset('images/calmats/community-triptych.webp') }}"
          alt="Potret tiga gaya komunitas CALMATS di ruang interior dan taman kota"
          width="1024"
          height="576"
          fetchpriority="high"
          class="h-[clamp(220px,48dvh,500px)] w-full object-cover"
        >
      </div>

      <div class="mt-5 flex flex-col items-center text-center sm:mt-6">
        <h1 class="font-serif text-3xl tracking-[-0.025em] text-ink sm:text-4xl">Share your Calmats moment</h1>
        <p class="mt-2 max-w-lg text-sm text-stone">Berbagi gaya, proses, dan keseharian bersama CALMATS tanpa perlu menjadi yang paling bising.</p>
        <a href="#share" class="btn btn-solid mt-4 w-full max-w-[420px]">
          Upload your photo wearing calmats
        </a>
      </div>
    </div>

    {{-- Approved Community Feed --}}
    <section id="feed" class="mt-16 border-t border-mist pt-12 md:mt-20">
      <div class="flex flex-wrap items-end justify-between gap-4 border-b border-mist pb-5">
        <div>
          <p class="eyebrow">Community Feed</p>
          <h2 class="mt-1.5 font-serif text-3xl tracking-[-0.025em] sm:text-4xl">Stories from the collective</h2>
        </div>
        @if ($communityPosts->isNotEmpty())
          <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone tabular-nums">{{ $communityPosts->count() }} kiriman disetujui</p>
        @endif
      </div>

      @if ($communityPosts->isNotEmpty())
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          @foreach ($communityPosts as $post)
            <article class="flex flex-col border border-mist bg-paper p-3">
              <div class="flex items-center justify-between gap-4 pb-3 text-[0.68rem] font-semibold uppercase tracking-[0.14em] text-stone">
                <span>{{ $post->user->name }}</span>
                <span>{{ $post->published_at?->translatedFormat('d M Y') }}</span>
              </div>
              <div class="overflow-hidden bg-surface">
                <img
                  src="{{ asset('storage/'.$post->image) }}"
                  alt="Kiriman komunitas oleh {{ $post->user->name }}"
                  width="900"
                  height="1125"
                  loading="lazy"
                  class="aspect-[4/5] w-full object-cover"
                >
              </div>
              <p class="mt-4 text-sm leading-6 text-ink">{{ $post->caption }}</p>
            </article>
          @endforeach
        </div>
      @else
        <div class="mt-8 border border-dashed border-mist bg-paper/50 px-6 py-14 text-center">
          <p class="font-serif text-2xl italic text-ink">Belum ada kiriman komunitas yang dipublikasikan.</p>
          <p class="mx-auto mt-2 max-w-md text-sm text-stone">Kirim foto dan ceritamu melalui formulir di bawah. Setiap kiriman diperiksa admin sebelum tampil di sini.</p>
        </div>
      @endif
    </section>

    {{-- Upload Form --}}
    <section id="share" class="mt-16 grid gap-10 border border-mist bg-paper p-6 sm:p-10 lg:mt-20 lg:grid-cols-12 lg:p-14">
      <div class="lg:col-span-5">
        <p class="eyebrow">Your pace, your story</p>
        <h2 class="mt-3 font-serif text-4xl tracking-[-0.03em] text-ink sm:text-5xl">Wear it your way.</h2>
        <p class="mt-4 max-w-md text-sm leading-7 text-stone">Bagikan interpretasi, keseharian, atau proses kreatifmu bersama CALMATS. Setiap kiriman akan diperiksa admin sebelum tampil di feed.</p>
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
                  <span class="mt-2 block text-xs text-stone">JPG, PNG, atau WebP, maksimal 5 MB</span>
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
              <textarea id="community-caption" name="caption" x-model="caption" maxlength="500" rows="4" required placeholder="Ceritakan momen, gaya, atau proses kreatifmu..." class="mt-2 w-full rounded-[2px] border border-mist bg-surface px-4 py-3 text-sm text-ink placeholder:text-stone/70 focus:border-accent">{{ old('caption') }}</textarea>
              @error('caption')<p class="mt-2 text-sm text-accent" role="alert">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-accent w-full sm:w-auto">Kirim untuk ditinjau</button>
          </form>
        @else
          <div class="border border-mist bg-surface p-6 sm:p-8">
            <h3 class="font-serif text-3xl italic text-ink">Masuk untuk berbagi.</h3>
            <p class="mt-3 text-sm leading-6 text-stone">Login terlebih dahulu agar kiriman tersimpan di akunmu dan status moderasinya dapat dilihat.</p>
            <a href="{{ route('login') }}" class="btn btn-solid mt-6">Login</a>
          </div>
        @endauth
      </div>
    </section>

    {{-- User Submissions Status --}}
    @auth
      @if ($mySubmissions->isNotEmpty())
        <section class="mt-16 border-t border-mist pt-12">
          <div class="border-b border-mist pb-5">
            <p class="eyebrow">Kiriman saya</p>
            <h2 class="mt-1.5 font-serif text-3xl tracking-[-0.025em]">Status moderasi</h2>
          </div>
          <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($mySubmissions as $submission)
              <article class="overflow-hidden border border-mist bg-paper">
                <img
                  src="{{ asset('storage/'.$submission->image) }}"
                  alt="Kiriman komunitas milikmu"
                  width="800"
                  height="600"
                  loading="lazy"
                  class="aspect-[4/3] w-full object-cover"
                >
                <div class="p-5">
                  <span @class([
                    'inline-flex border px-2.5 py-1 text-[0.68rem] font-semibold uppercase tracking-[0.12em]',
                    'border-amber-800/25 bg-amber-100 text-amber-950' => $submission->status === 'pending',
                    'border-green-800/25 bg-green-100 text-green-950' => $submission->status === 'approved',
                    'border-red-800/25 bg-red-100 text-red-950' => $submission->status === 'rejected',
                  ])>
                    {{ match ($submission->status) { 'approved' => 'Disetujui', 'rejected' => 'Ditolak', default => 'Menunggu moderasi' } }}
                  </span>
                  <p class="mt-4 line-clamp-3 text-sm leading-6 text-stone">{{ $submission->caption }}</p>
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
