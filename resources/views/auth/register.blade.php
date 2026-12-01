<x-auth-shell
  title="Register"
  heading="Buat akun"
  :simple="true"
>
  <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
    @csrf
    <div>
      <label for="name" class="text-xs font-semibold uppercase tracking-[0.14em]">Nama lengkap</label>
      <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}" class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
      @error('name')<p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="email" class="text-xs font-semibold uppercase tracking-[0.14em]">Email</label>
      <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
      @error('email')<p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
      <div>
        <label for="password" class="text-xs font-semibold uppercase tracking-[0.14em]">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
      </div>
      <div>
        <label for="password_confirmation" class="text-xs font-semibold uppercase tracking-[0.14em]">Ulangi sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
      </div>
    </div>
    @error('password')<p class="text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
    <p class="text-xs text-stone">Minimal 8 karakter.</p>
    <button type="submit" class="btn btn-solid w-full">Buat akun</button>
  </form>

  <p class="mt-6 border-t border-mist pt-5 text-sm text-stone">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-accent hover:underline">Login</a></p>
</x-auth-shell>
