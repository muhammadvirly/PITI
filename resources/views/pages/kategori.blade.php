@extends('layouts.app')

@section('title', 'Kategori — PITI')

@section('content')
<main id="rekap-kategori" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md sm:px-gutter-lg py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl pb-24 lg:pb-gutter-xl flex flex-col gap-gutter-lg lg:gap-section">
    <!-- Page Header -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Pengeluaran per Kategori</h1>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-balance">Ringkasan pengeluaran berdasarkan kategori yang ditarik langsung dari data transaksi</p>
        </div>
    </section>

    <!-- Period & Category Filter -->
    <section aria-label="Filter rentang waktu dan kategori" class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Pilih periode">
                @php
                    $periods = [
                        'hari' => '1 Hari',
                        'minggu' => 'Minggu',
                        'bulan' => 'Bulan',
                        'tahun' => 'Tahun',
                    ];
                @endphp
                @foreach ($periods as $key => $label)
                    @php $active = $period === $key; @endphp
                    <a href="{{ route('kategori', array_filter(['period' => $key, 'category_id' => $selectedCategoryId])) }}"
                       class="inline-flex items-center justify-center px-gutter-md py-2 rounded font-label text-label-sm transition-colors duration-state-change {{ $active ? 'bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary' : 'bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface border border-light-outline-variant dark:border-dark-outline-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
                Periode aktif: <strong class="text-light-on-surface dark:text-dark-on-surface">{{ $periodLabel }}</strong>
            </span>
        </div>

        <form method="GET" action="{{ route('kategori') }}" class="pt-gutter-sm border-t border-light-outline-variant dark:border-dark-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
            <input type="hidden" name="period" value="{{ $period }}">

            <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm flex-1 max-w-md">
                <label for="filter-category-id" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant whitespace-nowrap">
                    Filter Kategori:
                </label>
                <select id="filter-category-id"
                        name="category_id"
                        onchange="this.form.submit()"
                        class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-label text-label-sm px-gutter-md py-2 focus:border-emerald-brand focus:ring-emerald-brand">
                    <option value="all" {{ $selectedCategoryId === null ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach ($filterOptions as $catOption)
                        <option value="{{ $catOption->id }}" {{ $selectedCategoryId === (int) $catOption->id ? 'selected' : '' }}>
                            {{ $catOption->name }}
                        </option>
                    @endforeach
                    @if ($expenseTx->contains(fn ($tx) => empty($tx->category_id)))
                        <option value="0" {{ $selectedCategoryId === 0 ? 'selected' : '' }}>Tanpa Kategori</option>
                    @endif
                </select>
            </div>

            @if ($selectedCategoryId !== null)
                <a href="{{ route('kategori', ['period' => $period]) }}"
                   class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-label text-label-sm hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low transition-colors">
                    <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Reset Kategori</span>
                </a>
            @endif
        </form>
    </section>

    <!-- Summary Strip -->
    @if ($selectedCategoryId !== null && $selectedCategoryMeta)
        <section aria-label="Ringkasan kategori terpilih" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
            <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Pengeluaran {{ $selectedCategoryMeta['name'] }}</h2>
                <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($selectedCategoryAmount, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $selectedCategoryCount }} transaksi pada {{ $periodLabel }}</p>
            </article>

            <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Porsi dari Total Pengeluaran</h2>
                <p class="font-headline text-headline-lg text-light-primary dark:text-dark-primary tabular-nums">{{ $selectedCategoryShare }}%</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">Dari total Rp {{ number_format($totalPengeluaranPeriode, 0, ',', '.') }}</p>
            </article>

            <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Rata-rata per Transaksi</h2>
                <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($selectedCategoryAvg, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ $selectedCategoryMeta['description'] !== '' ? $selectedCategoryMeta['description'] : 'Kategori terpilih' }}</p>
            </article>
        </section>
    @else
        <section aria-label="Ringkasan pengeluaran kategori" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
            <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Pengeluaran</h2>
                <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($totalPengeluaranPeriode, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ $expenseTx->count() }} transaksi pengeluaran</p>
            </article>

            <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kategori Terpakai</h2>
                <p class="font-headline text-headline-lg text-light-primary dark:text-dark-primary tabular-nums">{{ $rows->where('amount', '>', 0)->count() }} kategori</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Memiliki pengeluaran pada periode ini</p>
            </article>

            <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kategori Tertinggi</h2>
                <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface truncate">{{ $topCategory['name'] ?? '-' }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
                    {{ $topCategory ? 'Rp ' . number_format($topCategory['amount'], 0, ',', '.') . ' (' . $topCategory['pct'] . '%)' : 'Belum ada data' }}
                </p>
            </article>
        </section>
    @endif

    <!-- Category Expense Breakdown -->
    <section aria-label="Rincian pengeluaran per kategori" class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant overflow-hidden">
        <header class="px-gutter-md sm:px-gutter-lg py-gutter-md border-b border-light-outline-variant dark:border-dark-outline-variant flex items-center justify-between gap-gutter-sm">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                {{ $selectedCategoryMeta ? 'Ringkasan Kategori: ' . $selectedCategoryMeta['name'] : 'Rincian Pengeluaran per Kategori' }}
            </h2>
            <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $visibleRows->count() }} item</span>
        </header>

        @if ($visibleRows->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    Belum ada transaksi pengeluaran untuk rentang <strong>{{ $periodLabel }}</strong>.
                </p>
                <a href="{{ route('transaksi') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg">
                    <i data-lucide="arrow-left-right" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Ke Halaman Transaksi</span>
                </a>
            </div>
        @else
            <div class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
                @foreach ($visibleRows as $row)
                    <div class="p-gutter-md sm:px-gutter-lg sm:py-gutter-md flex flex-col gap-gutter-sm">
                        <div class="flex items-center justify-between gap-gutter-md">
                            <div class="flex items-center gap-gutter-sm min-w-0">
                                <span class="w-9 h-9 rounded bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container flex items-center justify-center shrink-0">
                                    <i data-lucide="{{ $row['icon'] }}" class="w-4 h-4" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <a href="{{ route('kategori', ['period' => $period, 'category_id' => $row['id']]) }}"
                                       class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface hover:text-light-primary dark:hover:text-dark-primary truncate block transition-colors">
                                        {{ $row['name'] }}
                                    </a>
                                    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
                                        {{ $row['count'] }} transaksi • {{ $row['pct'] }}% dari total pengeluaran
                                    </p>
                                </div>
                            </div>

                            <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface tabular-nums whitespace-nowrap">
                                Rp {{ number_format($row['amount'], 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="w-full h-2 rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low overflow-hidden">
                            <div class="h-full rounded-full bg-light-primary dark:bg-dark-primary" style="width: {{ min(100, $row['pct']) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Detail Transaksi Kategori Terpilih -->
    @if ($selectedCategoryId !== null && $selectedCategoryMeta)
        <section aria-label="Daftar transaksi kategori {{ $selectedCategoryMeta['name'] }}" class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant overflow-hidden">
            <header class="px-gutter-md sm:px-gutter-lg py-gutter-md border-b border-light-outline-variant dark:border-dark-outline-variant flex items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">
                    Daftar Transaksi — {{ $selectedCategoryMeta['name'] }}
                </h2>
                <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
                    {{ $filteredDetailTx->count() }} transaksi
                </span>
            </header>

            @if ($filteredDetailTx->isEmpty())
                <div class="p-gutter-xl text-center">
                    <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
                        Tidak ada transaksi pada kategori <strong>{{ $selectedCategoryMeta['name'] }}</strong> untuk <strong>{{ $periodLabel }}</strong>.
                    </p>
                </div>
            @else
                <div class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
                    @foreach ($filteredDetailTx as $tx)
                        @php
                            $txDt = $tx->transaction_date instanceof \Carbon\CarbonInterface
                                ? $tx->transaction_date
                                : \Illuminate\Support\Carbon::parse($tx->transaction_date);
                        @endphp
                        <div class="p-gutter-md sm:px-gutter-lg sm:py-gutter-md flex items-center justify-between gap-gutter-md">
                            <div class="min-w-0 flex flex-col gap-gutter-xs">
                                <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">
                                    {{ $tx->title ?: ($tx->note ?: $selectedCategoryMeta['name']) }}
                                </p>
                                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    {{ $txDt->format('d M Y') }}
                                    @if (!empty($tx->wallet?->name))
                                        • {{ $tx->wallet->name }}
                                    @endif
                                    @if (!empty($tx->note) && $tx->note !== $tx->title)
                                        • {{ $tx->note }}
                                    @endif
                                </p>
                            </div>

                            <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface tabular-nums whitespace-nowrap">
                                Rp {{ number_format((int) $tx->amount, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</main>
@endsection