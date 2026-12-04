<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'PITI — Manajemen Keuangan Pribadi')</title>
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
            'headline-lg': ['24px', { lineHeight: '32px', letterSpacing: '-0.4px', fontWeight: '600' }],
            'headline-md': ['20px', { lineHeight: '28px', letterSpacing: '-0.25px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
          },
          transitionDuration: {
            'state-change': '120ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>
    (function () {
      try {
        const mode = localStorage.getItem('piti-theme') || 'light';
        const isDark = mode === 'dark' || (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', isDark);
      } catch (e) {}
    })();
  </script>
</head>
<body class="bg-light-background dark:bg-dark-background text-light-on-background dark:text-dark-on-background font-body antialiased selection:bg-light-primary-container selection:text-light-on-primary-container">
  <div class="min-h-screen flex flex-col justify-between gap-gutter-lg px-gutter-md py-gutter-lg sm:px-gutter-lg sm:py-gutter-xl lg:px-gutter-xl lg:py-gutter-xl">
    <header class="w-full max-w-md mx-auto flex items-center justify-between gap-gutter-sm py-gutter-xs">
      <a href="{{ url('/') }}" class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand rounded">
        <span class="inline-flex items-center justify-center w-9 h-9 rounded-md bg-emerald-brand text-light-on-primary">
          <i data-lucide="wallet" class="w-5 h-5" aria-hidden="true"></i>
        </span>
        <span class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface tracking-tight">PITI</span>
      </a>

      <button type="button" onclick="toggleTheme()" aria-label="Ubah tema tampilan" class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface dark:bg-dark-surface text-light-on-surface-variant dark:text-dark-on-surface-variant border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
        <i data-lucide="moon" class="w-4 h-4 dark:hidden" aria-hidden="true"></i>
        <i data-lucide="sun" class="w-4 h-4 hidden dark:inline-block" aria-hidden="true"></i>
      </button>
    </header>

    <main class="w-full max-w-md mx-auto my-auto py-gutter-sm">
      @yield('content')
    </main>

    <footer class="w-full max-w-md mx-auto text-center py-gutter-xs">
      <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">PITI · Manajemen Keuangan Pribadi</p>
    </footer>
  </div>

  <script>
    function toggleTheme() {
      const root = document.documentElement;
      const isDark = root.classList.toggle('dark');
      try {
        localStorage.setItem('piti-theme', isDark ? 'dark' : 'light');
      } catch (e) {}
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    }

    function togglePassword(inputId, iconId) {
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

    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    });
  </script>
</body>
</html>