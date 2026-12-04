@extends('layouts.app')

@section('title', 'Pengaturan — PITI')

@section('content')
<main id="pengaturan" class="flex-1 w-full max-w-4xl mx-auto px-gutter-md sm:px-gutter-lg py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl pb-24 lg:pb-gutter-xl flex flex-col gap-gutter-lg lg:gap-section">
    <!-- Page Header -->
    <section class="flex flex-col gap-gutter-xs">
        <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Pengaturan</h1>
        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-balance">Sesuaikan preferensi tampilan aplikasi dan profil akun keuangan Anda</p>
    </section>

    <!-- Flash & Validation Alerts -->
    @if (session('success'))
        <div class="rounded-md bg-light-primary-container dark:bg-dark-primary-container border border-light-outline-variant dark:border-dark-outline-variant px-gutter-md py-3 flex items-center justify-between gap-gutter-sm" role="status">
            <div class="flex items-center gap-gutter-sm">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-light-primary dark:text-dark-primary shrink-0" aria-hidden="true"></i>
                <p class="font-label text-label-sm text-light-on-primary-container dark:text-dark-on-primary-container">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-light-on-primary-container dark:text-dark-on-primary-container">
                <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-md bg-light-error-container dark:bg-dark-error-container border border-light-error dark:border-dark-error px-gutter-md py-3 text-light-on-error-container dark:text-dark-on-error-container font-body text-body-sm" role="alert">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Appearance Card -->
    <section class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Tema Tampilan</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Pilih mode warna antarmuka yang paling nyaman untuk mata Anda</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm" role="radiogroup" aria-label="Pilihan tema">
            <button type="button" id="theme-opt-light" onclick="selectThemeOption('light')" class="rounded-md border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background p-gutter-md flex items-center gap-gutter-sm font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">
                <i data-lucide="sun" class="w-4 h-4" aria-hidden="true"></i>
                <span>Terang</span>
            </button>
            <button type="button" id="theme-opt-dark" onclick="selectThemeOption('dark')" class="rounded-md border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background p-gutter-md flex items-center gap-gutter-sm font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">
                <i data-lucide="moon" class="w-4 h-4" aria-hidden="true"></i>
                <span>Gelap</span>
            </button>
            <button type="button" id="theme-opt-system" onclick="selectThemeOption('system')" class="rounded-md border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background p-gutter-md flex items-center gap-gutter-sm font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">
                <i data-lucide="monitor" class="w-4 h-4" aria-hidden="true"></i>
                <span>Sistem</span>
            </button>
        </div>
    </section>

    <!-- Profile & Preferences Form -->
    <section class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Profil &amp; Preferensi</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Informasi dasar akun dan mata uang pencatatan</p>
        </div>

        <form id="settings-form" method="POST" action="{{ route('pengaturan.update') }}" class="flex flex-col gap-gutter-md" onsubmit="saveLocalPreferences()">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <label for="set-name" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama Lengkap</label>
                    <input id="set-name" name="name" type="text" required value="{{ old('name', auth()->user()?->name ?? '') }}" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="set-email" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Email</label>
                    <input id="set-email" name="email" type="email" required value="{{ old('email', auth()->user()?->email ?? '') }}" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <label for="set-currency" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Mata Uang Default</label>
                    <select id="set-currency" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                        <option value="IDR" selected>Rupiah Indonesia (IDR)</option>
                        <option value="USD">Dolar Amerika Serikat (USD)</option>
                    </select>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="set-cycle" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Awal Siklus Bulanan</label>
                    <select id="set-cycle" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                        <option value="1" selected>Tanggal 1 setiap bulan</option>
                        <option value="25">Tanggal 25 setiap bulan</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
                <button type="submit" class="px-gutter-lg py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:opacity-90">Simpan Pengaturan</button>
            </div>
        </form>
    </section>

    <!-- Change Password Form -->
    <section class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Ubah Kata Sandi</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Gunakan kata sandi minimal 8 karakter untuk menjaga keamanan akun Anda</p>
        </div>

        <form id="password-form" method="POST" action="{{ route('pengaturan.password') }}" class="flex flex-col gap-gutter-md">
            @csrf

            <div class="flex flex-col gap-gutter-xs">
                <label for="set-current-password" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kata Sandi Saat Ini</label>
                <div class="relative">
                    <input id="set-current-password" name="current_password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi saat ini" class="w-full rounded border {{ $errors->has('current_password') ? 'border-light-error dark:border-dark-error' : 'border-light-outline-variant dark:border-dark-outline-variant' }} bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md pl-gutter-md pr-11 py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                    <button type="button" onclick="toggleSettingsPassword('set-current-password', 'eye-set-current')" aria-label="Tampilkan atau sembunyikan kata sandi saat ini" class="absolute inset-y-0 right-0 w-10 flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface rounded-r focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                        <i id="eye-set-current" data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <label for="set-new-password" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kata Sandi Baru</label>
                    <div class="relative">
                        <input id="set-new-password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded border {{ $errors->has('password') ? 'border-light-error dark:border-dark-error' : 'border-light-outline-variant dark:border-dark-outline-variant' }} bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md pl-gutter-md pr-11 py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                        <button type="button" onclick="toggleSettingsPassword('set-new-password', 'eye-set-new')" aria-label="Tampilkan atau sembunyikan kata sandi baru" class="absolute inset-y-0 right-0 w-10 flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface rounded-r focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                            <i id="eye-set-new" data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="set-confirm-password" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Konfirmasi Kata Sandi Baru</label>
                    <div class="relative">
                        <input id="set-confirm-password" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="w-full rounded border {{ $errors->has('password') ? 'border-light-error dark:border-dark-error' : 'border-light-outline-variant dark:border-dark-outline-variant' }} bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md pl-gutter-md pr-11 py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                        <button type="button" onclick="toggleSettingsPassword('set-confirm-password', 'eye-set-confirm')" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi baru" class="absolute inset-y-0 right-0 w-10 flex items-center justify-center text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface rounded-r focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                            <i id="eye-set-confirm" data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
                <button type="submit" class="px-gutter-lg py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:opacity-90">Perbarui Kata Sandi</button>
            </div>
        </form>
    </section>
</main>
@endsection

@push('scripts')
<script>
    function toggleSettingsPassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';

        if (icon) {
            const nextIcon = isHidden ? 'eye-off' : 'eye';
            const freshIcon = document.createElement('i');
            freshIcon.id = iconId;
            freshIcon.setAttribute('data-lucide', nextIcon);
            freshIcon.setAttribute('class', 'w-4 h-4');
            freshIcon.setAttribute('aria-hidden', 'true');
            icon.replaceWith(freshIcon);
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }
        }
    }
    function highlightThemeButton(mode) {
        ['light', 'dark', 'system'].forEach((m) => {
            const btn = document.getElementById(`theme-opt-${m}`);
            if (!btn) return;
            const active = m === mode;
            btn.className = active
                ? 'rounded-md border border-emerald-brand bg-light-primary-container dark:bg-dark-primary-container p-gutter-md flex items-center gap-gutter-sm font-label text-label-lg text-light-on-primary-container dark:text-dark-on-primary-container'
                : 'rounded-md border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background p-gutter-md flex items-center gap-gutter-sm font-label text-label-lg text-light-on-surface dark:text-dark-on-surface';
        });
    }

    function selectThemeOption(mode) {
        if (window.setPitiTheme) window.setPitiTheme(mode);
        highlightThemeButton(mode);
    }

    function saveLocalPreferences() {
        try {
            localStorage.setItem('piti-currency', document.getElementById('set-currency')?.value || 'IDR');
            localStorage.setItem('piti-cycle', document.getElementById('set-cycle')?.value || '1');
        } catch (_) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
        let current = 'light';
        try {
            current = localStorage.getItem('piti-theme') || 'light';
            const savedCurrency = localStorage.getItem('piti-currency');
            const savedCycle = localStorage.getItem('piti-cycle');
            if (savedCurrency && document.getElementById('set-currency')) {
                document.getElementById('set-currency').value = savedCurrency;
            }
            if (savedCycle && document.getElementById('set-cycle')) {
                document.getElementById('set-cycle').value = savedCycle;
            }
        } catch (_) {}
        highlightThemeButton(current);
    });
</script>
@endpush