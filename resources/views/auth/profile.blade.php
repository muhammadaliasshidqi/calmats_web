<x-layouts.app title="Profile, CALMATS">
  <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-10 lg:py-16">
    <header class="grid items-end gap-6 border-b border-mist pb-8 md:grid-cols-12">
      <div class="md:col-span-8">
        <p class="eyebrow">Personal space / Account</p>
        <h1 class="mt-3 font-serif text-5xl tracking-[-0.03em] text-ink sm:text-6xl">Profilmu.</h1>
        <p class="mt-3 max-w-xl text-sm text-stone">Kelola informasi dasar dan keamanan akun CALMATS dari satu tempat.</p>
      </div>
      <div class="md:col-span-4 md:text-right">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone">Member sejak {{ auth()->user()->created_at->format('M Y') }}</p>
      </div>
    </header>

    @if (session('status'))
      <div class="mt-6 border border-green-800/20 bg-green-800/10 px-5 py-3.5 text-sm text-green-950" role="status">{{ session('status') }}</div>
    @endif

    <div class="mt-8 grid gap-7 lg:grid-cols-2">
      <article class="border border-mist bg-paper p-6 sm:p-9">
        <p class="eyebrow">Profile information</p>
        <h2 class="mt-3 font-serif text-3xl text-ink">Identitas akun</h2>
        <p class="mt-2 text-sm text-stone">Nama ini akan digunakan pada pengalaman pemesanan berikutnya.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="mt-7 space-y-5">
          @csrf
          @method('PATCH')
          <div>
            <label for="name" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink">Nama lengkap</label>
            <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name', auth()->user()->name) }}" class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
            @error('name')<p class="mt-2 text-sm text-accent" role="alert">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="email" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', auth()->user()->email) }}" class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
            @error('email')<p class="mt-2 text-sm text-accent" role="alert">{{ $message }}</p>@enderror
          </div>
          <button type="submit" class="btn btn-accent">Simpan profil</button>
        </form>
      </article>

      <article class="border border-ink bg-ink p-6 text-surface sm:p-9">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-paper/65">Account security</p>
        <h2 class="mt-3 font-serif text-3xl">Ubah kata sandi</h2>
        <p class="mt-2 text-sm text-paper/70">Gunakan kata sandi unik dengan minimal delapan karakter.</p>

        <form method="POST" action="{{ route('profile.password') }}" class="mt-7 space-y-5">
          @csrf
          @method('PUT')
          <div>
            <label for="current_password" class="text-xs font-semibold uppercase tracking-[0.14em]">Sandi saat ini</label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="mt-2 h-11 w-full rounded-[2px] border border-paper/25 bg-paper/10 px-4 text-sm text-paper focus:border-paper/60">
            @error('current_password', 'passwordUpdate')<p class="mt-2 text-sm text-red-300" role="alert">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="new_password" class="text-xs font-semibold uppercase tracking-[0.14em]">Sandi baru</label>
            <input id="new_password" name="password" type="password" autocomplete="new-password" required class="mt-2 h-11 w-full rounded-[2px] border border-paper/25 bg-paper/10 px-4 text-sm text-paper focus:border-paper/60">
          </div>
          <div>
            <label for="new_password_confirmation" class="text-xs font-semibold uppercase tracking-[0.14em]">Ulangi sandi baru</label>
            <input id="new_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="mt-2 h-11 w-full rounded-[2px] border border-paper/25 bg-paper/10 px-4 text-sm text-paper focus:border-paper/60">
          </div>
          @error('password', 'passwordUpdate')<p class="text-sm text-red-300" role="alert">{{ $message }}</p>@enderror
          <button type="submit" class="btn bg-surface text-ink hover:bg-accent hover:text-paper">Perbarui sandi</button>
        </form>
      </article>
    </div>
  </section>
</x-layouts.app>
