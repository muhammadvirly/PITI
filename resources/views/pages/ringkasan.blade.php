@extends('layouts.app')

@section('title', 'Dashboard Keuangan — PITI')

@section('content')
<main id="dashboard" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md sm:px-gutter-lg py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl pb-24 lg:pb-gutter-xl flex flex-col gap-gutter-lg lg:gap-section">
    <!-- Page Header -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Dashboard Keuangan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-balance">Pantau arus kas, pengeluaran kategori, dan progres tabungan Anda secara langsung</p>
        </div>

        <form method="GET" action="{{ route('ringkasan') }}" class="relative inline-flex items-center">
            <input type="hidden" name="expense_range" value="{{ $expenseRange }}">
            <i data-lucide="calendar" class="w-4 h-4 text-light-on-surface-variant dark:text-dark-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true"></i>
            <input id="month-filter" name="month" type="month" aria-label="Filter bulan" value="{{ $activeMonth }}" onchange="this.form.submit()" class="pl-10 pr-gutter-md py-2.5 rounded bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface border border-light-outline-variant dark:border-dark-outline-variant font-label text-label-sm tabular-nums focus:border-emerald-brand focus:ring-emerald-brand">
        </form>
    </section>

    <!-- Flash Alert -->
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

    <!-- Top Metrics Row -->
    <section aria-label="Metrik keuangan utama" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Pemasukan Bulan Ini</h2>
                <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container">
                    <i data-lucide="arrow-down-left" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-headline text-headline-lg text-light-primary dark:text-dark-primary tabular-nums">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">Periode {{ $activeMonth }}</p>
            </div>
        </article>



        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Sisa Uang</h2>
                <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container">
                    <i data-lucide="wallet" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-headline text-headline-lg {{ $sisaUang >= 0 ? 'text-light-primary dark:text-dark-primary' : 'text-light-error dark:text-dark-error' }} tabular-nums">{{ $sisaUang >= 0 ? '+' : '-' }}Rp {{ number_format(abs($sisaUang), 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ number_format($remPct, 1, ',', '.') }}% tersisa bulan ini</p>
            </div>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Tabungan</h2>
                <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container">
                    <i data-lucide="piggy-bank" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($totalTabungan, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">Target Rp {{ number_format($totalTargetTabungan, 0, ',', '.') }}</p>
            </div>
        </article>
    </section>

    <!-- Detail Pengeluaran: Hari, Minggu, Bulan, Tahun -->
    <section aria-label="Detail pengeluaran per rentang waktu" class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-xs">
            <div>
                <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Detail Pengeluaran per Periode</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Ringkasan pengeluaran harian, mingguan, bulanan, dan tahunan</p>
            </div>
            <a href="{{ route('kategori', ['period' => $selectedExpenseMeta['period_param']]) }}" class="font-label text-label-sm text-light-primary dark:text-dark-primary hover:underline">Lihat analisis kategori</a>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
            @foreach ($expensePeriods as $key => $item)
                @php $isSelectedRange = $expenseRange === $key; @endphp
                <a href="{{ route('ringkasan', ['month' => $activeMonth, 'expense_range' => $key]) }}"
                   class="h-full rounded-md border p-gutter-md flex flex-col justify-between gap-gutter-xs transition-colors duration-state-change {{ $isSelectedRange ? 'bg-light-primary-container/40 dark:bg-dark-primary-container/30 border-emerald-brand' : 'bg-light-background dark:bg-dark-background border-light-outline-variant dark:border-dark-outline-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low' }}">
                    <div class="flex items-center justify-between gap-gutter-xs">
                        <span class="font-label text-label-sm {{ $isSelectedRange ? 'text-light-primary dark:text-dark-primary' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant' }}">{{ $item['label'] }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $item['count'] }} tx</span>
                    </div>
                    <p class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($item['amount'], 0, ',', '.') }}</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $item['sublabel'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Main Dashboard Grid -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <!-- Left Column: Recent Transactions -->
        <article class="lg:col-span-7 rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Transaksi Terakhir</h2>
                <a href="{{ route('transaksi') }}" class="font-label text-label-sm text-light-primary dark:text-dark-primary hover:underline">Lihat semua</a>
            </header>

            @if ($latestTx->isEmpty())
                <div class="py-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Belum ada transaksi tercatat di database.</p>
                    <a href="{{ route('transaksi') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg">
                        <i data-lucide="arrow-left-right" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Ke Halaman Transaksi</span>
                    </a>
                </div>
            @else
                <ul class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
                    @foreach ($latestTx as $tx)
                        @php $isIncome = $tx->type === 'pemasukan'; @endphp
                        <li class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-gutter-md">
                            <div class="flex items-center gap-gutter-sm min-w-0">
                                <span class="w-10 h-10 rounded {{ $isIncome ? 'bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container' : 'bg-light-surface-container-low dark:bg-dark-surface-container-low text-light-on-surface-variant dark:text-dark-on-surface-variant' }} flex items-center justify-center shrink-0">
                                    <i data-lucide="{{ $isIncome ? 'arrow-down-left' : 'arrow-up-right' }}" class="w-4 h-4" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">{{ $tx->title }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant truncate tabular-nums">
                                        {{ $tx->category?->name ?? 'Tanpa Kategori' }} • {{ optional($tx->transaction_date)->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            <span class="font-title text-title-md {{ $isIncome ? 'text-light-primary dark:text-dark-primary' : 'text-light-on-surface dark:text-dark-on-surface' }} tabular-nums whitespace-nowrap">
                                {{ $isIncome ? '+' : '-' }}Rp {{ number_format((int) $tx->amount, 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </article>

        <!-- Right Column: Pengeluaran per Kategori -->
        <article class="lg:col-span-5 rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex items-center justify-between gap-gutter-sm">
                <div class="min-w-0">
                    <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface truncate">Pengeluaran per Kategori</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $selectedExpenseMeta['label'] }} • Rp {{ number_format($selectedExpenseTotal, 0, ',', '.') }}</p>
                </div>
                <a href="{{ route('kategori', ['period' => $selectedExpenseMeta['period_param']]) }}" class="font-label text-label-sm text-light-primary dark:text-dark-primary hover:underline shrink-0">Lihat rekap</a>
            </header>

            <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Pilih periode pengeluaran kategori">
                @foreach ($expensePeriods as $key => $item)
                    @php $activeTab = $expenseRange === $key; @endphp
                    <a href="{{ route('ringkasan', ['month' => $activeMonth, 'expense_range' => $key]) }}"
                       class="px-3 py-1.5 rounded font-label text-label-sm transition-colors {{ $activeTab ? 'bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary' : 'bg-light-background dark:bg-dark-background text-light-on-surface-variant dark:text-dark-on-surface-variant border border-light-outline-variant dark:border-dark-outline-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low' }}">
                        {{ $key === 'hari' ? 'Hari' : ($key === 'minggu' ? 'Minggu' : ($key === 'bulan' ? 'Bulan' : 'Tahun')) }}
                    </a>
                @endforeach
            </div>

            @if ($topCategories->isEmpty())
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant py-gutter-md">Belum ada pengeluaran pada rentang {{ strtolower($selectedExpenseMeta['label']) }} ({{ $selectedExpenseMeta['sublabel'] }}).</p>
            @else
                <div class="flex flex-col gap-gutter-md">
                    @foreach ($topCategories as $item)
                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">{{ $item['name'] }}</span>
                                <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums whitespace-nowrap">{{ $item['pct'] }}% • Rp {{ number_format($item['amount'], 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low overflow-hidden">
                                <div class="h-full rounded-full bg-light-primary dark:bg-dark-primary" style="width: {{ min(100, $item['pct']) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </article>
    </section>
</main>
@endsection