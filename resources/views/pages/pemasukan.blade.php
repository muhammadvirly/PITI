@extends('layouts.app')

@section('title', 'Pemasukan & Gaji — PITI')

@section('mobile-action')
    <button type="button" onclick="openIncomeModal()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-sm hover:opacity-90">
        <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
        <span>Pemasukan</span>
    </button>
@endsection

@php
    $sourceFilter = request('source', 'all');
    $sources = ['Gaji Tetap', 'Freelance', 'Bonus', 'Investasi', 'Hadiah', 'Lainnya'];
    if (!in_array($sourceFilter, array_merge(['all'], $sources), true)) {
        $sourceFilter = 'all';
    }

    $sourceIcons = [
        'Gaji Tetap' => 'briefcase',
        'Freelance' => 'laptop',
        'Bonus' => 'award',
        'Investasi' => 'trending-up',
        'Hadiah' => 'gift',
        'Lainnya' => 'plus-circle',
    ];

    $allIncomes = ($incomes ?? collect())->values();

    $resolveSource = function ($tx) {
        if (!empty($tx->source)) {
            return $tx->source;
        }
        $catName = strtolower($tx->category?->name ?? '');
        if (str_contains($catName, 'gaji')) return 'Gaji Tetap';
        if (str_contains($catName, 'freelance') || str_contains($catName, 'bonus')) return 'Freelance';
        return 'Lainnya';
    };

    $totalIncome = (int) $allIncomes->sum('amount');
    $salaryIncome = (int) $allIncomes->filter(fn ($t) => $resolveSource($t) === 'Gaji Tetap')->sum('amount');
    $extraIncome = max(0, $totalIncome - $salaryIncome);

    $salaryPct = $totalIncome > 0 ? round(($salaryIncome / $totalIncome) * 100, 1) : 0;
    $extraPct = $totalIncome > 0 ? round(($extraIncome / $totalIncome) * 100, 1) : 0;

    $filteredIncomes = $sourceFilter === 'all'
        ? $allIncomes
        : $allIncomes->filter(fn ($t) => $resolveSource($t) === $sourceFilter)->values();

    $walletList = ($wallets ?? collect())->values();
@endphp

@section('content')
<main id="pemasukan" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md sm:px-gutter-lg py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl pb-24 lg:pb-gutter-xl flex flex-col gap-gutter-lg lg:gap-section">
    <!-- Page Header -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Pemasukan &amp; Gaji</h1>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-pretty">Catat dan kelompokkan sumber penghasilan dari gaji tetap, freelance, bonus, hingga investasi</p>
        </div>

        <button type="button" onclick="openIncomeModal()" class="hidden lg:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
            <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
            <span>Catat Pemasukan</span>
        </button>
    </section>

    <!-- Flash Alert -->
    @if (session('success'))
        <div class="rounded-md bg-light-primary-container dark:bg-dark-primary-container border border-light-outline-variant dark:border-dark-outline-variant px-gutter-md py-3 flex items-center justify-between gap-gutter-sm" role="status">
            <div class="flex items-center gap-gutter-sm">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-light-primary dark:text-dark-primary shrink-0" aria-hidden="true"></i>
                <p class="font-label text-label-sm text-light-on-primary-container dark:text-light-on-primary-container">{{ session('success') }}</p>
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

    <!-- Summary Metrics -->
    <section aria-label="Ringkasan pemasukan" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Pemasukan</h2>
                <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container">
                    <i data-lucide="arrow-down-left" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-headline text-headline-lg text-light-primary dark:text-dark-primary tabular-nums">+Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $allIncomes->count() }} entri pemasukan tercatat</p>
            </div>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Gaji Tetap</h2>
                <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    <i data-lucide="briefcase" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">+Rp {{ number_format($salaryIncome, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ number_format($salaryPct, 1, ',', '.') }}% dari total pemasukan</p>
            </div>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Freelance &amp; Tambahan</h2>
                <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-light-secondary-container dark:bg-dark-secondary-container text-light-on-secondary-container dark:text-dark-on-secondary-container">
                    <i data-lucide="laptop" class="w-4 h-4" aria-hidden="true"></i>
                </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">+Rp {{ number_format($extraIncome, 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ number_format($extraPct, 1, ',', '.') }}% dari total pemasukan</p>
            </div>
        </article>
    </section>

    <!-- Source Filter -->
    <section aria-label="Pilih sumber pemasukan" class="flex flex-col gap-gutter-md">
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Sumber Pemasukan</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Pilih sumber untuk menyaring daftar pemasukan</p>
        </header>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-gutter-sm">
            <a href="{{ route('pemasukan', ['source' => 'all']) }}"
               class="flex items-center justify-center gap-gutter-xs px-gutter-sm py-2.5 rounded border font-label text-label-sm transition-colors duration-state-change {{ $sourceFilter === 'all' ? 'border-emerald-brand bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container' : 'border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low' }}">
                <i data-lucide="layers" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Semua</span>
            </a>

            @foreach ($sources as $src)
                @php $activeSrc = $sourceFilter === $src; @endphp
                <a href="{{ route('pemasukan', ['source' => $src]) }}"
                   class="flex items-center justify-center gap-gutter-xs px-gutter-sm py-2.5 rounded border font-label text-label-sm transition-colors duration-state-change {{ $activeSrc ? 'border-emerald-brand bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container' : 'border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low' }}">
                    <i data-lucide="{{ $sourceIcons[$src] ?? 'circle-dollar-sign' }}" class="w-4 h-4 shrink-0 text-emerald-brand" aria-hidden="true"></i>
                    <span>{{ $src }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Income Table (Desktop) & Card List (Mobile) -->
    <section aria-label="Daftar pemasukan" class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant overflow-hidden">
        <header class="px-gutter-md sm:px-gutter-lg py-gutter-md border-b border-light-outline-variant dark:border-dark-outline-variant flex items-center justify-between gap-gutter-sm">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Daftar Pemasukan</h2>
            <span class="px-gutter-sm py-gutter-xs rounded-full bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container font-label text-label-sm tabular-nums">{{ $filteredIncomes->count() }} entri</span>
        </header>

        @if ($filteredIncomes->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    <i data-lucide="inbox" class="w-5 h-5" aria-hidden="true"></i>
                </span>
                <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Belum ada pemasukan tercatat</p>
                <button type="button" onclick="openIncomeModal()" class="mt-gutter-xs px-gutter-md py-gutter-xs rounded bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container font-label text-label-sm">Catat Pemasukan</button>
            </div>
        @else
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background">
                            <th class="px-gutter-lg py-gutter-sm font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama Pemasukan</th>
                            <th class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Sumber</th>
                            <th class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Tanggal</th>
                            <th class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant text-right">Nominal</th>
                            <th class="px-gutter-lg py-gutter-sm font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
                        @foreach ($filteredIncomes as $inc)
                            @php
                                $srcLabel = $resolveSource($inc);
                                $iconName = $sourceIcons[$srcLabel] ?? 'circle-dollar-sign';
                                $dateIso = $inc->transaction_date instanceof \Carbon\CarbonInterface
                                    ? $inc->transaction_date->format('Y-m-d')
                                    : \Illuminate\Support\Carbon::parse($inc->transaction_date)->format('Y-m-d');
                            @endphp
                            <tr class="hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low transition-colors">
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container shrink-0">
                                            <i data-lucide="{{ $iconName }}" class="w-4 h-4" aria-hidden="true"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface block truncate">{{ $inc->title }}</span>
                                            @if ($inc->note)
                                                <span class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant block truncate">{{ $inc->note }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-md py-gutter-md">
                                    <span class="px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface font-label text-label-sm">{{ $srcLabel }}</span>
                                </td>
                                <td class="px-gutter-md py-gutter-md font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $dateIso }}</td>
                                <td class="px-gutter-md py-gutter-md text-right font-title text-title-md text-light-primary dark:text-dark-primary tabular-nums">+Rp {{ number_format((int) $inc->amount, 0, ',', '.') }}</td>
                                <td class="px-gutter-lg py-gutter-md text-right">
                                    <div class="inline-flex items-center gap-gutter-xs">
                                        <button type="button"
                                                data-id="{{ $inc->id }}"
                                                data-title="{{ $inc->title }}"
                                                data-source="{{ $srcLabel }}"
                                                data-amount="{{ (int) $inc->amount }}"
                                                data-date="{{ $dateIso }}"
                                                data-note="{{ $inc->note ?? '' }}"
                                                onclick="openEditIncomeModal(this)"
                                                aria-label="Edit {{ $inc->title }}"
                                                class="p-gutter-xs rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container dark:hover:bg-dark-surface-container">
                                            <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('pemasukan.destroy', $inc->id) }}"
                                              class="inline"
                                              data-confirm-delete="true"
                                              data-confirm-title="Hapus Pemasukan"
                                              data-confirm-item="{{ $inc->title }}"
                                              data-confirm-message="Apakah Anda yakin ingin menghapus catatan pemasukan berikut?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    aria-label="Hapus {{ $inc->title }}"
                                                    class="p-gutter-xs rounded text-light-error dark:text-dark-error hover:bg-light-error-container dark:hover:bg-dark-error-container">
                                                <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile List -->
            <div class="md:hidden divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
                @foreach ($filteredIncomes as $inc)
                    @php
                        $srcLabel = $resolveSource($inc);
                        $iconName = $sourceIcons[$srcLabel] ?? 'circle-dollar-sign';
                        $dateIso = $inc->transaction_date instanceof \Carbon\CarbonInterface
                            ? $inc->transaction_date->format('Y-m-d')
                            : \Illuminate\Support\Carbon::parse($inc->transaction_date)->format('Y-m-d');
                    @endphp
                    <div class="p-gutter-md flex items-center justify-between gap-gutter-sm">
                        <div class="flex items-center gap-gutter-sm min-w-0">
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container shrink-0">
                                <i data-lucide="{{ $iconName }}" class="w-4 h-4" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">{{ $inc->title }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant truncate tabular-nums">{{ $srcLabel }} · {{ $dateIso }}</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-gutter-xs shrink-0">
                            <span class="font-title text-title-md text-light-primary dark:text-dark-primary tabular-nums">+Rp {{ number_format((int) $inc->amount, 0, ',', '.') }}</span>
                            <div class="flex items-center gap-gutter-xs">
                                <button type="button"
                                        data-id="{{ $inc->id }}"
                                        data-title="{{ $inc->title }}"
                                        data-source="{{ $srcLabel }}"
                                        data-amount="{{ (int) $inc->amount }}"
                                        data-date="{{ $dateIso }}"
                                        data-note="{{ $inc->note ?? '' }}"
                                        onclick="openEditIncomeModal(this)"
                                        aria-label="Edit {{ $inc->title }}"
                                        class="p-gutter-xs rounded text-light-on-surface-variant dark:text-dark-on-surface-variant">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                </button>
                                <form method="POST"
                                      action="{{ route('pemasukan.destroy', $inc->id) }}"
                                      class="inline"
                                      data-confirm-delete="true"
                                      data-confirm-title="Hapus Pemasukan"
                                      data-confirm-item="{{ $inc->title }}"
                                      data-confirm-message="Apakah Anda yakin ingin menghapus catatan pemasukan berikut?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            aria-label="Hapus {{ $inc->title }}"
                                            class="p-gutter-xs rounded text-light-error dark:text-dark-error">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection

@push('modals')
<!-- Modal Catat / Edit Pemasukan -->
<div id="income-modal" class="hidden fixed inset-0 z-40 bg-dark-background/50 flex items-center justify-center p-gutter-md sm:p-gutter-lg overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="inc-modal-title">
    <div class="w-full max-w-md rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg my-auto">
        <header class="flex items-center justify-between gap-gutter-sm">
            <h2 id="inc-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Catat Pemasukan</h2>
            <button type="button" onclick="closeIncomeModal()" aria-label="Tutup dialog" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
            </button>
        </header>

        <form id="income-form" method="POST" action="{{ route('pemasukan.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <input type="hidden" id="inc-method-field" name="_method" value="" disabled>

            <div class="flex flex-col gap-gutter-xs">
                <label for="inc-source" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Pilih Sumber Pemasukan</label>
                <select id="inc-source" name="source" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                    @foreach ($sources as $src)
                        <option value="{{ $src }}">{{ $src }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="inc-name" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama Pemasukan <span class="text-light-error dark:text-dark-error">*</span></label>
                <input id="inc-name" name="title" type="text" required placeholder="Contoh: Gaji Bulanan PT Nusantara" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <label for="inc-amount" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nominal (Rp) <span class="text-light-error dark:text-dark-error">*</span></label>
                    <input id="inc-amount" name="amount" type="text" inputmode="numeric" required placeholder="5.000.000" oninput="formatIncRp(this)" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 tabular-nums focus:border-emerald-brand focus:ring-emerald-brand">
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <label for="inc-date" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Tanggal Diterima</label>
                    <input id="inc-date" name="transaction_date" type="date" required value="{{ now()->format('Y-m-d') }}" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 tabular-nums focus:border-emerald-brand focus:ring-emerald-brand">
                </div>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="inc-note" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Catatan (Opsional)</label>
                <input id="inc-note" name="note" type="text" placeholder="Detail tambahan..." class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <div class="flex items-center justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
                <button type="button" onclick="closeIncomeModal()" class="px-gutter-md py-2.5 rounded border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-lg hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">Batal</button>
                <button type="submit" id="inc-submit-btn" class="px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:opacity-90">Simpan Pemasukan</button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    const incStoreUrl = @json(route('pemasukan.store'));
    const incUpdateTemplate = @json(route('pemasukan.update', ['transaction' => '__ID__']));
    const currentIncSource = @json($sourceFilter);

    function formatIncRp(el) {
        const d = parseInt(String(el.value).replace(/\D/g, ''), 10) || 0;
        el.value = d > 0 ? new Intl.NumberFormat('id-ID').format(d) : '';
    }

    function resetIncSubmit() {
        const btn = document.getElementById('inc-submit-btn');
        if (!btn) return;
        btn.dataset.submitting = '0';
        btn.disabled = false;
        btn.classList.remove('opacity-60', 'cursor-not-allowed');
    }

    function openIncomeModal() {
        const form = document.getElementById('income-form');
        const methodInput = document.getElementById('inc-method-field');
        form.reset();
        form.action = incStoreUrl;
        methodInput.value = '';
        methodInput.disabled = true;
        document.getElementById('inc-modal-title').textContent = 'Catat Pemasukan';
        document.getElementById('inc-source').value = currentIncSource !== 'all' ? currentIncSource : 'Gaji Tetap';
        document.getElementById('inc-date').value = @json(now()->format('Y-m-d'));
        resetIncSubmit();
        document.getElementById('income-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function openEditIncomeModal(btn) {
        const form = document.getElementById('income-form');
        const methodInput = document.getElementById('inc-method-field');
        const id = btn.dataset.id;
        const amountVal = parseInt(btn.dataset.amount || '0', 10);

        form.action = incUpdateTemplate.replace('__ID__', id);
        methodInput.disabled = false;
        methodInput.value = 'PUT';
        document.getElementById('inc-modal-title').textContent = 'Edit Pemasukan';
        document.getElementById('inc-source').value = btn.dataset.source || 'Gaji Tetap';
        document.getElementById('inc-name').value = btn.dataset.title || '';
        document.getElementById('inc-amount').value = amountVal > 0 ? new Intl.NumberFormat('id-ID').format(amountVal) : '';
        document.getElementById('inc-date').value = btn.dataset.date || '';
        document.getElementById('inc-note').value = btn.dataset.note || '';
        resetIncSubmit();
        document.getElementById('income-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function closeIncomeModal() {
        document.getElementById('income-modal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('income-form');
        if (form) {
            form.addEventListener('submit', function () {
                const btn = document.getElementById('inc-submit-btn');
                if (!btn) return;
                if (btn.dataset.submitting === '1') return false;
                btn.dataset.submitting = '1';
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
            });
        }
    });
</script>
@endpush