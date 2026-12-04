@extends('layouts.auth')

@section('title', 'Daftar Akun — PITI')

@section('content')
<section class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg shadow-sm">
  <header class="flex flex-col gap-gutter-xs">
    <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Buat Akun PITI</h1>
    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Mulai catat keuangan pribadi Anda dengan lebih teratur dalam hitungan menit.</p>
  </header>

  @if ($errors->any())
    <div class="rounded-md bg-light-error-container dark:bg-dark-error-container border border-light-outline-variant dark:border-dark-outline-variant px-gutter-md py-2.5 flex items-center gap-gutter-sm" role="alert">
      <i data-lucide="alert-circle" class="w-4 h-4 text-light-error dark:text-dark-error shrink-0" aria-hidden="true"></i>
      <p class="font-label text-label-sm text-light-on-error-container dark:text-dark-on-error-container">{{ $errors->first() }}</p>
    </div>
  @endif

  <form method="POST" action="{{ route('register.submit') }}" class="flex flex-col gap-gutter-md">
    @csrf

    <div class="flex flex-col gap-gutter-xs">
      <label for="reg-name" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama Lengkap</label>
      <input id="reg-name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Contoh: Raka Pratama" class="w-full rounded border {{ $errors->has('name') ? 'border-light-error dark:border-dark-error' : 'border-light-outline-variant dark:border-dark-outline-variant' }} bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="reg-email" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Alamat Email</label>
      <input id="reg-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" class="w-full rounded border {{ $errors->has('email') ? 'border-light-error dark:border-dark-error' : 'border-light-outline-variant dark:border-dark-outline-variant' }} bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="reg-password" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kata Sandi</label>
      <div class="relative">
        <input id="reg-password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded border {{ $errors->has('password') ? 'border-light-error dark:border-dark-error' : 'border-light-outline-variant dark:border-dark-outline-variant' }} bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md pl-gutter-md pr-11 py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
        <button type="button" onclick="togglePassword('reg-password', 'eye-reg-1')" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute inset-y-0 right-0 w-10 flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface rounded-r focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
          <i id="eye-reg-1" data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="reg-confirm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Konfirmasi Kata Sandi</label>
      <div class="relative">
        <input id="reg-confirm" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi" class="w-full rounded border {{ $errors->has('password') ? 'border-light-error dark:border-dark-error' : 'border-light-outline-variant dark:border-dark-outline-variant' }} bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md pl-gutter-md pr-11 py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
        <button type="button" onclick="togglePassword('reg-confirm', 'eye-reg-2')" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" class="absolute inset-y-0 right-0 w-10 flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface rounded-r focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
          <i id="eye-reg-2" data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <div class="flex items-start gap-gutter-sm py-gutter-xs">
      <input id="reg-terms" name="terms" type="checkbox" value="1" {{ old('terms') ? 'checked' : '' }} required class="mt-0.5 w-4 h-4 rounded-sm border-light-outline-variant dark:border-dark-outline-variant text-emerald-brand focus:ring-emerald-brand bg-light-background dark:bg-dark-background">
      <label for="reg-terms" class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant cursor-pointer select-none leading-relaxed">Saya menyetujui Syarat &amp; Ketentuan serta Kebijakan Privasi PITI.</label>
    </div>

    <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
      <span>Daftar Akun</span>
    </button>
  </form>

  <p class="text-center font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant pt-gutter-sm border-t border-light-outline-variant dark:border-dark-outline-variant">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="font-label text-label-sm text-light-primary dark:text-dark-primary hover:underline">Masuk di sini</a>
  </p>
</section>
@endsection
