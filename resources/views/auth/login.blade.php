<x-auth-shell
  title="Login"
  heading="Login"
  :simple="true"
>
  <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
    @csrf
    <div>
      <label for="email" class="text-xs font-semibold uppercase tracking-[0.14em]">Email</label>
      <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
      @error('email')<p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
    </div>
    <div>
      <div class="flex items-center justify-between gap-4">
        <label for="password" class="text-xs font-semibold uppercase tracking-[0.14em]">Kata sandi</label>
        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-accent hover:underline">Lupa sandi?</a>
      </div>
      <input id="password" name="password" type="password" autocomplete="current-password" required class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
      @error('password')<p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-3 text-sm text-stone">
      <input type="checkbox" name="remember" value="1" class="h-5 w-5 border-mist"> Ingat saya
    </label>
    <button type="submit" class="btn btn-solid w-full">Masuk</button>
  </form>

  <div class="mt-6 space-y-2 border-t border-mist pt-5 text-sm text-stone">
    <p>Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-accent hover:underline">Buat akun</a></p>
    <p>Admin? <a href="{{ url('/admin/login') }}" class="font-semibold text-accent hover:underline">Control room</a></p>
  </div>
</x-auth-shell>
