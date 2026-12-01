<x-auth-shell
  title="Lupa Password"
  heading="Lupa sandi?"
  description="Masukkan email untuk menerima tautan reset."
  :simple="true"
>
  @if (session('status'))
    <div class="mt-6 border border-green-800/20 bg-green-800/10 px-4 py-3 text-sm text-green-950" role="status">{{ session('status') }}</div>
  @endif

  <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5">
    @csrf
    <div>
      <label for="email" class="text-xs font-semibold uppercase tracking-[0.14em]">Email</label>
      <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
      @error('email')<p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="btn btn-solid w-full">Kirim tautan reset</button>
  </form>

  <a href="{{ route('login') }}" class="link-line mt-6">Kembali ke login</a>
</x-auth-shell>
