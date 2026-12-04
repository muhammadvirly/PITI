@extends('layouts.app')

@section('title', 'Tabungan — PITI')

@section('mobile-action')
    <div class="flex items-center gap-gutter-xs">
        <button type="button" onclick="openTargetModal()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-2 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface font-label text-label-sm hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
            <i data-lucide="target" class="w-4 h-4" aria-hidden="true"></i>
            <span>Target</span>
        </button>
        <button type="button" onclick="openGoalModal()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-2 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-sm hover:opacity-90">
            <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
            <span>Nabung</span>
        </button>
    </div>
@endsection

@php
    $savingList = ($goals ?? collect())->values();
    $walletList = ($wallets ?? collect())->values();

    $totalSaved = (int) $savingList->sum('saved_amount');
    $totalTarget = (int) $savingList->sum('target_amount');
    $totalCount = $savingList->count();
    $avgSaved = $totalCount > 0 ? (int) round($totalSaved / $totalCount) : 0;
@endphp

@section('content')
<main id="target-tabungan" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md sm:px-gutter-lg py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl pb-24 lg:pb-gutter-xl flex flex-col gap-gutter-lg lg:gap-section">
    <!-- Page Header -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Tabungan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-balance">Catat nominal tabungan Anda dan atur target tabungan. Total terkumpul otomatis tampil di Dashboard.</p>
        </div>

        <div class="hidden lg:flex items-center gap-gutter-sm">
            <button type="button" onclick="openTargetModal()" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                <i data-lucide="target" class="w-4 h-4" aria-hidden="true"></i>
                <span>Target Tabungan</span>
            </button>

            <button type="button" onclick="openGoalModal()" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
                <span>Catat Tabungan</span>
            </button>
        </div>
    </section>

    <!-- Flash & Validation Alerts -->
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
    <section aria-label="Ringkasan tabungan" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Terkumpul</h2>
            <p class="font-headline text-headline-lg text-light-primary dark:text-dark-primary tabular-nums">Rp {{ number_format($totalSaved, 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Tersinkron ke Dashboard</p>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Target</h2>
            <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">
                {{ $totalTarget > 0 ? 'Rp ' . number_format($totalTarget, 0, ',', '.') : 'Tanpa Target' }}
            </p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $totalCount }} pos tabungan aktif</p>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Rata-rata per Pos</h2>
            <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($avgSaved, 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Akumulasi seluruh pos tabungan</p>
        </article>
    </section>

    <!-- Savings Grid -->
    @if ($savingList->isEmpty())
        <section class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container">
                <i data-lucide="piggy-bank" class="w-6 h-6" aria-hidden="true"></i>
            </span>
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Belum ada catatan tabungan</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant max-w-md">Mulai catat tabungan atau buat target tabungan Anda. Total terkumpul akan otomatis tampil di Dashboard.</p>
            <div class="mt-gutter-xs flex items-center gap-gutter-sm">
                <button type="button" onclick="openTargetModal()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface font-label text-label-lg">
                    <i data-lucide="target" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Target Tabungan</span>
                </button>
                <button type="button" onclick="openGoalModal()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg">
                    <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Catat Tabungan</span>
                </button>
            </div>
        </section>
    @else
        <section aria-label="Daftar tabungan" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($savingList as $item)
                @php
                    $savedVal = (int) $item->saved_amount;
                    $targetVal = (int) $item->target_amount;
                    $hasTarget = $targetVal > 0;
                    $pct = $hasTarget ? min(100, (int) round(($savedVal / $targetVal) * 100)) : 0;
                    $remVal = $hasTarget ? max(0, $targetVal - $savedVal) : 0;

                    $dateStr = $item->deadline
                        ? ($item->deadline instanceof \Carbon\CarbonInterface ? $item->deadline->format('Y-m-d') : \Illuminate\Support\Carbon::parse($item->deadline)->format('Y-m-d'))
                        : '';
                @endphp
                <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-sm">
                        <header class="flex items-start justify-between gap-gutter-sm">
                            <div class="flex items-center gap-gutter-sm min-w-0">
                                <span class="w-10 h-10 rounded bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container flex items-center justify-center shrink-0">
                                    <i data-lucide="{{ $item->icon ?: ($hasTarget ? 'target' : 'piggy-bank') }}" class="w-4 h-4" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">{{ $item->name }}</h2>
                                    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
                                        {{ $dateStr ? 'Tanggal ' . $dateStr : 'Tabungan aktif' }}
                                    </p>
                                </div>
                            </div>

                            <div class="inline-flex items-center gap-gutter-xs shrink-0">
                                <button type="button"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-saved="{{ $savedVal }}"
                                        data-target="{{ $targetVal }}"
                                        data-date="{{ $dateStr }}"
                                        onclick="openEditGoalModal(this)"
                                        aria-label="Edit tabungan {{ $item->name }}"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                                    <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
                                </button>

                                <form method="POST"
                                      action="{{ route('tabungan.destroy', $item->id) }}"
                                      class="inline"
                                      data-confirm-delete="true"
                                      data-confirm-title="Hapus Pos Tabungan"
                                      data-confirm-item="{{ $item->name }}"
                                      data-confirm-message="Apakah Anda yakin ingin menghapus pos tabungan berikut?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            aria-label="Hapus tabungan {{ $item->name }}"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded text-light-error dark:text-dark-error hover:bg-light-error-container dark:hover:bg-dark-error-container">
                                        <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </header>

                        <div class="pt-1 flex items-baseline justify-between gap-gutter-sm">
                            <div>
                                <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Terkumpul</p>
                                <p class="font-headline text-headline-md text-light-primary dark:text-dark-primary tabular-nums">Rp {{ number_format($savedVal, 0, ',', '.') }}</p>
                            </div>

                            @if ($hasTarget)
                                <div class="text-right">
                                    <p class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Target</p>
                                    <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($targetVal, 0, ',', '.') }}</p>
                                </div>
                            @endif
                        </div>

                        @if ($hasTarget)
                            <div class="flex flex-col gap-gutter-xs">
                                <div class="flex items-center justify-between font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
                                    <span>{{ $remVal > 0 ? 'Kurang Rp ' . number_format($remVal, 0, ',', '.') : 'Target tercapai' }}</span>
                                    <span>{{ $pct }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low overflow-hidden">
                                    <div class="h-full rounded-full bg-emerald-brand" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <button type="button"
                            data-id="{{ $item->id }}"
                            data-name="{{ $item->name }}"
                            data-saved="{{ $savedVal }}"
                            data-target="{{ $targetVal }}"
                            onclick="openDepositModal(this)"
                            class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface hover:bg-light-primary-container dark:hover:bg-dark-primary-container font-label text-label-lg transition-colors duration-state-change">
                        <i data-lucide="plus-circle" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Tambah Setoran</span>
                    </button>
                </article>
            @endforeach
        </section>
    @endif
</main>
@endsection

@push('modals')
<!-- POPUP FORM: Target Tabungan -->
<div id="target-modal" class="hidden fixed inset-0 z-40 bg-dark-background/50 flex items-center justify-center p-gutter-md sm:p-gutter-lg overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="target-modal-title">
    <div class="w-full max-w-md rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg my-auto">
        <header class="flex items-center justify-between gap-gutter-sm">
            <h2 id="target-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Target Tabungan</h2>
            <button type="button" onclick="closeTargetModal()" aria-label="Tutup dialog" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
            </button>
        </header>

        <form id="target-form" method="POST" action="{{ route('tabungan.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <input type="hidden" name="saved_amount" value="0">

            <div class="flex flex-col gap-gutter-xs">
                <label for="t-name" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama Target Tabungan <span class="text-light-error dark:text-dark-error">*</span></label>
                <input id="t-name" name="name" type="text" required placeholder="Contoh: Dana Darurat, Beli Laptop" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="t-amount" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nominal Target (Rp) <span class="text-light-error dark:text-dark-error">*</span></label>
                <div class="flex items-center gap-gutter-sm rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background px-gutter-md py-2.5 focus-within:border-emerald-brand">
                    <span class="font-title text-title-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Rp</span>
                    <input id="t-amount" name="target_amount" type="text" inputmode="numeric" required placeholder="10.000.000" oninput="formatGoalRp(this)" class="w-full border-0 bg-transparent p-0 font-title text-title-lg tabular-nums text-light-on-surface dark:text-dark-on-surface focus:ring-0">
                </div>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="t-deadline" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Target Tanggal</label>
                <input id="t-deadline" name="deadline" type="date" value="{{ now()->format('Y-m-d') }}" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md tabular-nums px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
                <button type="button" onclick="closeTargetModal()" class="px-gutter-md py-2.5 rounded bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-lg">Batal</button>
                <button type="submit" id="t-submit-btn" class="px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:opacity-90">Simpan Target</button>
            </footer>
        </form>
    </div>
</div>

<!-- POPUP FORM: Catat / Edit Tabungan -->
<div id="goal-modal" class="hidden fixed inset-0 z-40 bg-dark-background/50 flex items-center justify-center p-gutter-md sm:p-gutter-lg overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="goal-modal-title">
    <div class="w-full max-w-md rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg my-auto">
        <header class="flex items-center justify-between gap-gutter-sm">
            <h2 id="goal-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Catat Tabungan</h2>
            <button type="button" onclick="closeGoalModal()" aria-label="Tutup dialog" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
            </button>
        </header>

        <form id="goal-form" method="POST" action="{{ route('tabungan.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <input type="hidden" id="g-method-field" name="_method" value="" disabled>

            <div class="flex flex-col gap-gutter-xs">
                <label for="g-name" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama Tabungan <span class="text-light-error dark:text-dark-error">*</span></label>
                <input id="g-name" name="name" type="text" required placeholder="Contoh: Dana Darurat, Tabungan Liburan" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <label for="g-saved" id="g-saved-label" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Mau Nabung Berapa (Rp) <span class="text-light-error dark:text-dark-error">*</span></label>
                    <div class="flex items-center gap-gutter-sm rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background px-gutter-md py-2.5 focus-within:border-emerald-brand">
                        <span class="font-title text-title-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Rp</span>
                        <input id="g-saved" name="saved_amount" type="text" inputmode="numeric" required placeholder="500.000" oninput="formatGoalRp(this)" class="w-full border-0 bg-transparent p-0 font-title text-title-lg tabular-nums text-light-on-surface dark:text-dark-on-surface focus:ring-0">
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="g-target" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Target Tabungan (Opsional)</label>
                    <div class="flex items-center gap-gutter-sm rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background px-gutter-md py-2.5 focus-within:border-emerald-brand">
                        <span class="font-title text-title-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Rp</span>
                        <input id="g-target" name="target_amount" type="text" inputmode="numeric" placeholder="10.000.000" oninput="formatGoalRp(this)" class="w-full border-0 bg-transparent p-0 font-title text-title-md tabular-nums text-light-on-surface dark:text-dark-on-surface focus:ring-0">
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="g-deadline" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Tanggal Nabung</label>
                <input id="g-deadline" name="deadline" type="date" value="{{ now()->format('Y-m-d') }}" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md tabular-nums px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
                <button type="button" onclick="closeGoalModal()" class="px-gutter-md py-2.5 rounded bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-lg">Batal</button>
                <button type="submit" id="g-submit-btn" class="px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:opacity-90">Simpan Tabungan</button>
            </footer>
        </form>
    </div>
</div>

<!-- POPUP FORM: Tambah Setoran -->
<div id="deposit-modal" class="hidden fixed inset-0 z-40 bg-dark-background/50 flex items-center justify-center p-gutter-md sm:p-gutter-lg" role="dialog" aria-modal="true" aria-labelledby="deposit-modal-title">
    <div class="w-full max-w-sm rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
        <header class="flex items-center justify-between gap-gutter-sm">
            <h2 id="deposit-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Tambah Setoran</h2>
            <button type="button" onclick="closeDepositModal()" aria-label="Tutup dialog" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
            </button>
        </header>

        <form id="deposit-form" method="POST" action="" class="flex flex-col gap-gutter-md">
            @csrf
            <p id="dep-goal-sub" class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums"></p>

            <div class="flex flex-col gap-gutter-xs">
                <label for="dep-amount" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Mau Nabung Berapa (Rp) <span class="text-light-error dark:text-dark-error">*</span></label>
                <div class="flex items-center gap-gutter-sm rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background px-gutter-md py-2.5 focus-within:border-emerald-brand">
                    <span class="font-title text-title-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Rp</span>
                    <input id="dep-amount" name="amount" type="text" inputmode="numeric" required placeholder="250.000" oninput="formatGoalRp(this)" class="w-full border-0 bg-transparent p-0 font-title text-title-lg tabular-nums text-light-on-surface dark:text-dark-on-surface focus:ring-0">
                </div>
            </div>

            @if ($walletList->isNotEmpty())
                <div class="flex flex-col gap-gutter-xs">
                    <label for="dep-wallet" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Sumber Dompet (Opsional)</label>
                    <select id="dep-wallet" name="wallet_id" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                        <option value="">-- Tanpa Potong Dompet --</option>
                        @foreach ($walletList as $w)
                            <option value="{{ $w->id }}">{{ $w->name }} (Rp {{ number_format((int) $w->balance, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
                <button type="button" onclick="closeDepositModal()" class="px-gutter-md py-2.5 rounded bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-lg">Batal</button>
                <button type="submit" id="dep-submit-btn" class="px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:opacity-90">Simpan Setoran</button>
            </footer>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    const goalStoreUrl = @json(route('tabungan.store'));
    const goalUpdateTemplate = @json(route('tabungan.update', ['goal' => '__ID__']));
    const goalDepositTemplate = @json(route('tabungan.deposit', ['goal' => '__ID__']));
    const formatRp = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(Number(n) || 0));

    function formatGoalRp(el) {
        const d = parseInt(String(el.value).replace(/\D/g, ''), 10) || 0;
        el.value = d > 0 ? new Intl.NumberFormat('id-ID').format(d) : '';
    }

    function resetBtn(id) {
        const btn = document.getElementById(id);
        if (!btn) return;
        btn.dataset.submitting = '0';
        btn.disabled = false;
        btn.classList.remove('opacity-60', 'cursor-not-allowed');
    }

    function openTargetModal() {
        const form = document.getElementById('target-form');
        form.reset();
        form.action = goalStoreUrl;
        document.getElementById('t-deadline').value = @json(now()->format('Y-m-d'));
        resetBtn('t-submit-btn');
        document.getElementById('target-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function closeTargetModal() {
        document.getElementById('target-modal').classList.add('hidden');
    }

    function openGoalModal() {
        const form = document.getElementById('goal-form');
        const methodField = document.getElementById('g-method-field');
        form.reset();
        form.action = goalStoreUrl;
        methodField.value = '';
        methodField.disabled = true;
        document.getElementById('goal-modal-title').textContent = 'Catat Tabungan';
        document.getElementById('g-saved-label').innerHTML = 'Mau Nabung Berapa (Rp) <span class="text-light-error dark:text-dark-error">*</span>';
        document.getElementById('g-deadline').value = @json(now()->format('Y-m-d'));
        resetBtn('g-submit-btn');
        document.getElementById('goal-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function openEditGoalModal(btn) {
        const form = document.getElementById('goal-form');
        const methodField = document.getElementById('g-method-field');
        const id = btn.dataset.id;
        const savedVal = parseInt(btn.dataset.saved || '0', 10);
        const targetVal = parseInt(btn.dataset.target || '0', 10);

        form.action = goalUpdateTemplate.replace('__ID__', id);
        methodField.disabled = false;
        methodField.value = 'PUT';
        document.getElementById('goal-modal-title').textContent = 'Edit Tabungan';
        document.getElementById('g-saved-label').innerHTML = 'Total Terkumpul (Rp) <span class="text-light-error dark:text-dark-error">*</span>';
        document.getElementById('g-name').value = btn.dataset.name || '';
        document.getElementById('g-saved').value = savedVal > 0 ? new Intl.NumberFormat('id-ID').format(savedVal) : '0';
        document.getElementById('g-target').value = targetVal > 0 ? new Intl.NumberFormat('id-ID').format(targetVal) : '';
        document.getElementById('g-deadline').value = btn.dataset.date || '';
        resetBtn('g-submit-btn');
        document.getElementById('goal-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function closeGoalModal() {
        document.getElementById('goal-modal').classList.add('hidden');
    }

    function openDepositModal(btn) {
        const form = document.getElementById('deposit-form');
        const id = btn.dataset.id;
        const name = btn.dataset.name || '';
        const saved = parseInt(btn.dataset.saved || '0', 10);
        const target = parseInt(btn.dataset.target || '0', 10);

        form.reset();
        form.action = goalDepositTemplate.replace('__ID__', id);
        document.getElementById('dep-goal-sub').textContent = target > 0
            ? `${name} • Terkumpul: ${formatRp(saved)} / ${formatRp(target)}`
            : `${name} • Terkumpul saat ini: ${formatRp(saved)}`;
        resetBtn('dep-submit-btn');
        document.getElementById('deposit-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function closeDepositModal() {
        document.getElementById('deposit-modal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        ['target-form', 'goal-form', 'deposit-form'].forEach((formId) => {
            const form = document.getElementById(formId);
            if (!form) return;
            form.addEventListener('submit', function () {
                const btn = form.querySelector('button[type="submit"]');
                if (!btn) return;
                if (btn.dataset.submitting === '1') return false;
                btn.dataset.submitting = '1';
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
            });
        });
    });
</script>
@endpush