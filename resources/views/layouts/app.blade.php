<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PITI — Manajemen Keuangan')</title>

    <script>
        (function () {
            try {
                const mode = localStorage.getItem('piti-theme') || 'light';
                const isDark = mode === 'dark' || (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', isDark);
            } catch (_) {}
        })();
    </script>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'emerald-brand': '#059669',
                        'success': '#059669',
                        'warning': '#D97706',
                        'info': '#0284C7',
                        'light-primary': '#006948',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#D1FAE5',
                        'light-on-primary-container': '#003825',
                        'light-secondary': '#3E6753',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#E7F4EA',
                        'light-on-secondary-container': '#131E18',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-background': '#F8FAFC',
                        'light-on-background': '#0F172A',
                        'light-surface': '#FFFFFF',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F1F5F9',
                        'light-surface-container': '#E2E8F0',
                        'light-surface-container-high': '#CBD5E1',
                        'light-on-surface': '#0F172A',
                        'light-on-surface-variant': '#475569',
                        'light-outline': '#64748B',
                        'light-outline-variant': '#E2E8F0',
                        'dark-primary': '#68DBA9',
                        'dark-on-primary': '#003825',
                        'dark-primary-container': '#064E3B',
                        'dark-on-primary-container': '#A7F3D0',
                        'dark-secondary': '#A4D0B8',
                        'dark-on-secondary': '#0C3726',
                        'dark-secondary-container': '#1E293B',
                        'dark-on-secondary-container': '#E2E8F0',
                        'dark-error': '#FFB4AB',
                        'dark-on-error': '#690005',
                        'dark-error-container': '#93000A',
                        'dark-on-error-container': '#FFDAD6',
                        'dark-background': '#0B100D',
                        'dark-on-background': '#F1F5F9',
                        'dark-surface': '#131A16',
                        'dark-surface-container-lowest': '#0B100D',
                        'dark-surface-container-low': '#1B241F',
                        'dark-surface-container': '#243029',
                        'dark-surface-container-high': '#303E36',
                        'dark-on-surface': '#F1F5F9',
                        'dark-on-surface-variant': '#94A3B8',
                        'dark-outline': '#64748B',
                        'dark-outline-variant': '#243029',
                    },
                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '10px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '32px',
                        'page-margin': '24px',
                    },
                    fontFamily: {
                        'display': ['"Inter"', 'sans-serif'],
                        'headline': ['"Inter"', 'sans-serif'],
                        'title': ['"Inter"', 'sans-serif'],
                        'body': ['"Inter"', 'sans-serif'],
                        'label': ['"Inter"', 'sans-serif'],
                        'mono': ['"JetBrains Mono"', 'monospace'],
                    },
                    fontSize: {
                        'display-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.75px', fontWeight: '700' }],
                        'display-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.5px', fontWeight: '700' }],
                        'headline-lg': ['24px', { lineHeight: '32px', letterSpacing: '-0.4px', fontWeight: '600' }],
                        'headline-md': ['20px', { lineHeight: '28px', letterSpacing: '-0.25px', fontWeight: '600' }],
                        'title-lg': ['16px', { lineHeight: '24px', letterSpacing: '-0.1px', fontWeight: '600' }],
                        'title-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
                        'body-lg': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '400' }],
                        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
                        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
                        'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
                    },
                    transitionDuration: {
                        'state-change': '120ms',
                        'surface-enter': '200ms',
                        'surface-exit': '150ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
                    },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
</head>
<body class="bg-light-background dark:bg-dark-background text-light-on-background dark:text-dark-on-background font-body antialiased selection:bg-light-primary-container selection:text-light-on-primary-container">

    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Komponen Sidebar Desktop & Mobile Bottom Nav --}}
        <x-sidebar />

        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Mobile Top Bar --}}
            <header class="lg:hidden sticky top-0 z-20 bg-light-surface dark:bg-dark-surface border-b border-light-outline-variant dark:border-dark-outline-variant px-gutter-md sm:px-gutter-lg py-3 flex items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm min-w-0">
                    <button type="button"
                            id="mobile-menu-toggle"
                            onclick="window.toggleMobileMenu()"
                            aria-controls="mobile-nav-drawer"
                            aria-expanded="false"
                            aria-label="Buka menu navigasi"
                            class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand shrink-0">
                        <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
                    </button>
                    <a href="{{ route('ringkasan') }}" class="flex items-center gap-gutter-sm min-w-0">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-emerald-brand text-light-on-primary shrink-0">
                            <i data-lucide="wallet" class="w-4 h-4" aria-hidden="true"></i>
                        </span>
                        <span class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface truncate">PITI</span>
                    </a>
                </div>
                <div class="flex items-center gap-gutter-sm shrink-0">
                    <button type="button" onclick="window.togglePitiTheme()" aria-label="Ubah tema tampilan" class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface dark:bg-dark-surface text-light-on-surface-variant dark:text-dark-on-surface-variant border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                        <i data-lucide="moon" class="w-4 h-4 dark:hidden" aria-hidden="true"></i>
                        <i data-lucide="sun" class="w-4 h-4 hidden dark:inline-block" aria-hidden="true"></i>
                    </button>
                    @yield('mobile-action')
                </div>
            </header>

            {{-- Konten Utama Halaman --}}
            @yield('content')
        </div>
    </div>

    {{-- Slot Popup Modal per Halaman --}}
    @stack('modals')

    {{-- Reusable Delete Confirmation Modal --}}
    <div id="confirm-delete-modal"
         onclick="if (event.target === this) window.closeDeleteModal()"
         class="hidden fixed inset-0 z-50 bg-dark-background/55 backdrop-blur-[1px] flex items-center justify-center p-gutter-md sm:p-gutter-lg overflow-y-auto"
         role="dialog"
         aria-modal="true"
         aria-labelledby="confirm-delete-title"
         aria-describedby="confirm-delete-message"
         aria-hidden="true">
        <div class="w-full max-w-sm rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg my-auto shadow-xl">
            <header class="flex items-start justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm min-w-0">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-error-container dark:bg-dark-error-container text-light-error dark:text-dark-error shrink-0">
                        <i data-lucide="trash-2" class="w-5 h-5" aria-hidden="true"></i>
                    </span>
                    <h2 id="confirm-delete-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface truncate">Konfirmasi Hapus</h2>
                </div>
                <button type="button"
                        id="confirm-delete-close"
                        onclick="window.closeDeleteModal()"
                        aria-label="Tutup dialog konfirmasi"
                        class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                    <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
                </button>
            </header>

            <div class="flex flex-col gap-gutter-xs">
                <p id="confirm-delete-message" class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant leading-relaxed">
                    Apakah Anda yakin ingin menghapus data ini?
                </p>
                <p id="confirm-delete-item-wrap" class="hidden rounded-md bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant px-gutter-md py-2 font-title text-title-md text-light-on-surface dark:text-dark-on-surface break-words">
                    <span id="confirm-delete-item"></span>
                </p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>

            <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
                <button type="button"
                        id="confirm-delete-cancel"
                        onclick="window.closeDeleteModal()"
                        class="px-gutter-md py-2.5 rounded bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-lg hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                    Batal
                </button>
                <button type="button"
                        id="confirm-delete-submit"
                        onclick="window.confirmDeleteAction()"
                        class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-error dark:bg-dark-error text-light-on-error dark:text-dark-on-error font-label text-label-lg hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-error dark:focus-visible:ring-dark-error">
                    <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Ya, Hapus</span>
                </button>
            </footer>
        </div>
    </div>

    <script>
        window.setPitiTheme = function (mode) {
            try { localStorage.setItem('piti-theme', mode); } catch (_) {}
            const isDark = mode === 'dark' || (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', isDark);
            if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
            document.dispatchEvent(new CustomEvent('piti:themechange', { detail: { mode } }));
        };

        window.togglePitiTheme = function () {
            const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            window.setPitiTheme(next);
        };

        window.openMobileMenu = function () {
            const drawer = document.getElementById('mobile-nav-drawer');
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            if (!drawer) return;
            drawer.classList.remove('hidden');
            drawer.setAttribute('aria-hidden', 'false');
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
            document.body.classList.add('overflow-hidden');
            if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
            const closeBtn = document.getElementById('mobile-menu-close');
            if (closeBtn) closeBtn.focus();
        };

        window.closeMobileMenu = function () {
            const drawer = document.getElementById('mobile-nav-drawer');
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            if (!drawer || drawer.classList.contains('hidden')) return;
            drawer.classList.add('hidden');
            drawer.setAttribute('aria-hidden', 'true');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', 'false');
            }
            const deleteModal = document.getElementById('confirm-delete-modal');
            if (!deleteModal || deleteModal.classList.contains('hidden')) {
                document.body.classList.remove('overflow-hidden');
            }
        };

        window.toggleMobileMenu = function () {
            const drawer = document.getElementById('mobile-nav-drawer');
            if (!drawer) return;
            if (drawer.classList.contains('hidden')) {
                window.openMobileMenu();
            } else {
                window.closeMobileMenu();
            }
        };

        let pitiPendingDeleteForm = null;

        window.openDeleteModal = function (form) {
            const modal = document.getElementById('confirm-delete-modal');
            const titleEl = document.getElementById('confirm-delete-title');
            const messageEl = document.getElementById('confirm-delete-message');
            const itemWrapEl = document.getElementById('confirm-delete-item-wrap');
            const itemEl = document.getElementById('confirm-delete-item');
            const submitBtn = document.getElementById('confirm-delete-submit');
            if (!modal || !form) return;

            pitiPendingDeleteForm = form;

            if (titleEl) {
                titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi Hapus';
            }
            if (messageEl) {
                messageEl.textContent = form.dataset.confirmMessage || 'Apakah Anda yakin ingin menghapus data berikut?';
            }

            const itemName = (form.dataset.confirmItem || '').trim();
            if (itemWrapEl && itemEl) {
                if (itemName) {
                    itemEl.textContent = itemName;
                    itemWrapEl.classList.remove('hidden');
                } else {
                    itemEl.textContent = '';
                    itemWrapEl.classList.add('hidden');
                }
            }

            if (submitBtn) {
                submitBtn.dataset.submitting = '0';
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-60', 'cursor-not-allowed');
            }

            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
            if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();

            const cancelBtn = document.getElementById('confirm-delete-cancel');
            if (cancelBtn) cancelBtn.focus();
        };

        window.closeDeleteModal = function () {
            const modal = document.getElementById('confirm-delete-modal');
            const submitBtn = document.getElementById('confirm-delete-submit');
            pitiPendingDeleteForm = null;

            if (submitBtn) {
                submitBtn.dataset.submitting = '0';
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-60', 'cursor-not-allowed');
            }

            if (modal && !modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
            }

            const drawer = document.getElementById('mobile-nav-drawer');
            if (!drawer || drawer.classList.contains('hidden')) {
                document.body.classList.remove('overflow-hidden');
            }
        };

        window.confirmDeleteAction = function () {
            if (!pitiPendingDeleteForm) return;
            const submitBtn = document.getElementById('confirm-delete-submit');
            if (submitBtn) {
                if (submitBtn.dataset.submitting === '1') return;
                submitBtn.dataset.submitting = '1';
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-60', 'cursor-not-allowed');
            }
            const formToSubmit = pitiPendingDeleteForm;
            formToSubmit.dataset.confirmed = '1';
            pitiPendingDeleteForm = null;
            formToSubmit.submit();
        };

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (form.dataset.confirmDelete !== 'true') return;
            if (form.dataset.confirmed === '1') return;

            event.preventDefault();
            window.openDeleteModal(form);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                window.closeDeleteModal();
                window.closeMobileMenu();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>