@php
    $navItems = [
        ['route' => 'ringkasan',  'label' => 'Dashboard',        'icon' => 'layout-dashboard', 'mobile' => true],
        ['route' => 'pemasukan',  'label' => 'Pemasukan',        'icon' => 'arrow-down-left',  'mobile' => true],
        ['route' => 'transaksi',  'label' => 'Transaksi',        'icon' => 'arrow-left-right', 'mobile' => true],
        ['route' => 'kategori',   'label' => 'Kategori',         'icon' => 'tags',             'mobile' => false],
        ['route' => 'tabungan',   'label' => 'Target Tabungan',  'icon' => 'target',           'mobile' => false],
        ['route' => 'kalender',   'label' => 'Kalender',         'icon' => 'calendar-days',    'mobile' => false],
        ['route' => 'hutang',     'label' => 'Hutang & Piutang', 'icon' => 'handshake',        'mobile' => false],
        ['route' => 'laporan',    'label' => 'Laporan',          'icon' => 'bar-chart-3',      'mobile' => true],
        ['route' => 'pengaturan', 'label' => 'Pengaturan',       'icon' => 'settings',         'mobile' => true],
    ];

    $currentUser = auth()->user();
    $userName = $currentUser?->name ?? 'Pengguna';
    $userEmail = $currentUser?->email ?? '';
    $userInitials = collect(preg_split('/\s+/', trim($userName)) ?: [])
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'P';
@endphp

<!-- Desktop Sidebar -->
<aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 min-h-screen bg-light-surface dark:bg-dark-surface border-r border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg justify-between">
    <div class="flex flex-col gap-gutter-xl">
        <a href="{{ route('ringkasan') }}" class="flex items-center gap-gutter-sm px-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand rounded">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-md bg-emerald-brand text-light-on-primary">
                <i data-lucide="wallet" class="w-5 h-5" aria-hidden="true"></i>
            </span>
            <span class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface tracking-tight">PITI</span>
        </a>

        <nav aria-label="Navigasi utama" class="flex flex-col gap-1.5">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}"
                   @if($isActive) aria-current="page" @endif
                   class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded font-label text-label-lg transition-colors duration-state-change ease-state-change {{ $isActive ? 'bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low hover:text-light-on-surface dark:hover:text-dark-on-surface' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
        <button type="button" onclick="window.togglePitiTheme()" class="flex items-center justify-between w-full px-gutter-md py-2.5 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change">
            <span class="flex items-center gap-gutter-sm">
                <i data-lucide="moon" class="w-4 h-4 dark:hidden" aria-hidden="true"></i>
                <i data-lucide="sun" class="w-4 h-4 hidden dark:inline-block" aria-hidden="true"></i>
                <span class="dark:hidden">Mode Gelap</span>
                <span class="hidden dark:inline">Mode Terang</span>
            </span>
        </button>

        <div class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm">
            <div class="w-9 h-9 rounded-full bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container flex items-center justify-center font-title text-title-md shrink-0">
                {{ $userInitials }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">{{ $userName }}</p>
                @if ($userEmail !== '')
                    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant truncate">{{ $userEmail }}</p>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-gutter-sm w-full px-gutter-md py-2.5 rounded text-light-error dark:text-dark-error hover:bg-light-error-container/50 dark:hover:bg-dark-error-container/40 font-label text-label-lg transition-colors duration-state-change ease-state-change">
                <i data-lucide="log-out" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<!-- Mobile Drawer Menu (Burger Menu) -->
<div id="mobile-nav-drawer" class="lg:hidden fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="mobile-drawer-title" aria-hidden="true">
    <div id="mobile-nav-backdrop" onclick="window.closeMobileMenu()" class="fixed inset-0 bg-dark-background/55 backdrop-blur-[1px] transition-opacity duration-surface-enter"></div>

    <aside class="relative z-10 w-72 max-w-[85vw] h-full bg-light-surface dark:bg-dark-surface border-r border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between overflow-y-auto shadow-xl">
        <div class="flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between gap-gutter-sm pb-gutter-md border-b border-light-outline-variant dark:border-dark-outline-variant">
                <a href="{{ route('ringkasan') }}" onclick="window.closeMobileMenu()" class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand rounded">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-md bg-emerald-brand text-light-on-primary">
                        <i data-lucide="wallet" class="w-5 h-5" aria-hidden="true"></i>
                    </span>
                    <span id="mobile-drawer-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface tracking-tight">PITI</span>
                </a>

                <button type="button" id="mobile-menu-close" onclick="window.closeMobileMenu()" aria-label="Tutup menu navigasi" class="inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                    <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
                </button>
            </div>

            <nav aria-label="Menu navigasi mobile" class="flex flex-col gap-1.5">
                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       onclick="window.closeMobileMenu()"
                       @if($isActive) aria-current="page" @endif
                       class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded font-label text-label-lg transition-colors duration-state-change ease-state-change {{ $isActive ? 'bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low hover:text-light-on-surface dark:hover:text-dark-on-surface' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="flex flex-col gap-gutter-sm pt-gutter-md mt-gutter-lg border-t border-light-outline-variant dark:border-dark-outline-variant">
            <div class="flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm">
                <div class="w-9 h-9 rounded-full bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container flex items-center justify-center font-title text-title-md shrink-0">
                    {{ $userInitials }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">{{ $userName }}</p>
                    @if ($userEmail !== '')
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant truncate">{{ $userEmail }}</p>
                    @endif
                </div>
            </div>

            <button type="button" onclick="window.togglePitiTheme()" class="flex items-center gap-gutter-sm w-full px-gutter-md py-2.5 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change">
                <i data-lucide="moon" class="w-4 h-4 dark:hidden" aria-hidden="true"></i>
                <i data-lucide="sun" class="w-4 h-4 hidden dark:inline-block" aria-hidden="true"></i>
                <span class="dark:hidden">Mode Gelap</span>
                <span class="hidden dark:inline">Mode Terang</span>
            </button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-gutter-sm w-full px-gutter-md py-2.5 rounded text-light-error dark:text-dark-error hover:bg-light-error-container/50 dark:hover:bg-dark-error-container/40 font-label text-label-lg transition-colors duration-state-change ease-state-change">
                    <i data-lucide="log-out" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>
</div>

<!-- Mobile Bottom Navigation -->
<nav aria-label="Navigasi bawah mobile" class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-light-surface dark:bg-dark-surface border-t border-light-outline-variant dark:border-dark-outline-variant px-gutter-xs py-1.5 grid grid-cols-5">
    @foreach ($navItems as $item)
        @if ($item['mobile'])
            @php $isActive = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
               @if($isActive) aria-current="page" @endif
               class="flex flex-col items-center justify-center gap-gutter-xs py-gutter-xs px-1 font-label text-label-sm {{ $isActive ? 'text-light-primary dark:text-dark-primary' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant' }}">
                <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5" aria-hidden="true"></i>
                <span class="truncate max-w-full">{{ $item['label'] }}</span>
            </a>
        @endif
    @endforeach
</nav>
