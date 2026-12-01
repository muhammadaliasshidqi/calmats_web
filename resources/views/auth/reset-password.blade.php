<x-auth-shell
  title="Reset Password"
  heading="Sandi baru"
  :simple="true"
>
  <form method="POST" action="{{ route('password.update') }}" class="mt-7 space-y-5">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div>
      <label for="email" class="text-xs font-semibold uppercase tracking-[0.14em]">Email</label>
      <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', $email) }}" class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
      @error('email')<p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
    </div>
    <div>
      <label for="password" class="text-xs font-semibold uppercase tracking-[0.14em]">Kata sandi baru</label>
      <input id="password" name="password" type="password" autocomplete="new-password" required class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
    </div>
    <div>
      <label for="password_confirmation" class="text-xs font-semibold uppercase tracking-[0.14em]">Ulangi sandi baru</label>
      <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="mt-2 h-11 w-full rounded-[2px] border border-mist bg-surface px-4 text-sm focus:border-accent">
    </div>
    @error('password')<p class="text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
    <button type="submit" class="btn btn-solid w-full">Simpan kata sandi</button>
  </form>
</x-auth-shell>
