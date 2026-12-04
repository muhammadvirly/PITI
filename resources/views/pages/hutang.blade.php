@extends('layouts.app')

@section('title', 'Hutang & Piutang — PITI')

@section('mobile-action')
    <button type="button" onclick="openCreateDebtModal()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-sm hover:opacity-90">
        <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
        <span>Catat</span>
    </button>
@endsection

@php
    $debtItems = ($debts ?? collect())->values();

    $activeTab = request('tab', 'hutang');
    if (!in_array($activeTab, ['hutang', 'piutang'], true)) {
        $activeTab = 'hutang';
    }

    $unpaidHutang = (int) $debtItems->where('type', 'hutang')->where('is_paid', false)->sum('amount');
    $unpaidPiutang = (int) $debtItems->where('type', 'piutang')->where('is_paid', false)->sum('amount');
    $netPos = $unpaidPiutang - $unpaidHutang;

    $filteredDebts = $debtItems->where('type', $activeTab)->values();
@endphp

@section('content')
<main id="hutang-piutang" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md sm:px-gutter-lg py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl pb-24 lg:pb-gutter-xl flex flex-col gap-gutter-lg lg:gap-section">
    <!-- Page Header -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Hutang &amp; Piutang</h1>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-balance">Pantau sisa kewajiban pembayaran dan tagihan dana yang dipinjamkan</p>
        </div>

        <button type="button" onclick="openCreateDebtModal()" class="hidden lg:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
            <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
            <span>Catat Hutang / Piutang</span>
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
            <p class="font-title text-title-md">Periksa kembali input hutang / piutang:</p>
            <ul class="list-disc pl-5 mt-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Summary Cards -->
    <section aria-label="Ringkasan hutang dan piutang" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Sisa Hutang Saya</h2>
            <p class="font-headline text-headline-lg text-light-error dark:text-dark-error tabular-nums">Rp {{ number_format($unpaidHutang, 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kewajiban aktif yang belum lunas</p>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Sisa Piutang Orang</h2>
            <p class="font-headline text-headline-lg text-light-primary dark:text-dark-primary tabular-nums">Rp {{ number_format($unpaidPiutang, 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Tagihan aktif yang akan diterima</p>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Posisi Bersih</h2>
            <p class="font-headline text-headline-lg {{ $netPos >= 0 ? 'text-light-primary dark:text-dark-primary' : 'text-light-error dark:text-dark-error' }} tabular-nums">{{ $netPos >= 0 ? '+' : '-' }}Rp {{ number_format(abs($netPos), 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Piutang dikurangi hutang aktif</p>
        </article>
    </section>

    <!-- Tab & List -->
    <section class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant overflow-hidden">
        <div class="p-gutter-md sm:px-gutter-lg border-b border-light-outline-variant dark:border-dark-outline-variant flex items-center justify-between gap-gutter-sm">
            <div class="inline-flex items-center p-1 rounded-md bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant" role="tablist">
                <a href="{{ route('hutang', ['tab' => 'hutang']) }}"
                   role="tab"
                   aria-selected="{{ $activeTab === 'hutang' ? 'true' : 'false' }}"
                   class="px-gutter-md py-2 rounded font-label text-label-sm {{ $activeTab === 'hutang' ? 'bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface' }}">
                    Hutang Saya
                </a>
                <a href="{{ route('hutang', ['tab' => 'piutang']) }}"
                   role="tab"
                   aria-selected="{{ $activeTab === 'piutang' ? 'true' : 'false' }}"
                   class="px-gutter-md py-2 rounded font-label text-label-sm {{ $activeTab === 'piutang' ? 'bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface' }}">
                    Piutang Orang
                </a>
            </div>
        </div>

        @if ($filteredDebts->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Belum ada catatan {{ $activeTab }} di database.</p>
                <button type="button" onclick="openCreateDebtModal()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg">
                    <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Catat {{ ucfirst($activeTab) }}</span>
                </button>
            </div>
        @else
            <div class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
                @foreach ($filteredDebts as $d)
                    @php
                        $isPaid = (bool) $d->is_paid;
                        $dueStr = $d->due_date ? \Carbon\Carbon::parse($d->due_date)->format('Y-m-d') : '-';
                    @endphp
                    <div class="px-gutter-md sm:px-gutter-lg py-gutter-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
                        <div class="flex flex-col gap-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-gutter-sm">
                                <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate {{ $isPaid ? 'line-through opacity-70' : '' }}">{{ $d->person_or_label }}</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $isPaid ? 'bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container' : 'bg-warning/15 text-warning' }}">
                                    {{ $isPaid ? 'Lunas' : 'Aktif' }}
                                </span>
                            </div>
                            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">Jatuh tempo {{ $dueStr }}</p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between sm:justify-end gap-gutter-sm shrink-0">
                            <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface tabular-nums mr-1">Rp {{ number_format((int) $d->amount, 0, ',', '.') }}</span>

                            <form method="POST" action="{{ route('hutang.toggle-paid', $d->id) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-gutter-md py-2 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low font-label text-label-sm text-light-on-surface dark:text-dark-on-surface">
                                    {{ $isPaid ? 'Buka Kembali' : 'Tandai Lunas' }}
                                </button>
                            </form>

                            <button type="button"
                                    data-id="{{ $d->id }}"
                                    data-type="{{ $d->type }}"
                                    data-person="{{ $d->person_or_label }}"
                                    data-amount="{{ (int) $d->amount }}"
                                    data-due="{{ $d->due_date ? \Carbon\Carbon::parse($d->due_date)->format('Y-m-d') : '' }}"
                                    onclick="openEditDebtModal(this)"
                                    aria-label="Edit {{ $d->person_or_label }}"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                                <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
                            </button>

                            <form method="POST"
                                  action="{{ route('hutang.destroy', $d->id) }}"
                                  class="inline"
                                  data-confirm-delete="true"
                                  data-confirm-title="Hapus Catatan {{ ucfirst($d->type) }}"
                                  data-confirm-item="{{ $d->person_or_label }}"
                                  data-confirm-message="Apakah Anda yakin ingin menghapus catatan {{ $d->type }} berikut?">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        aria-label="Hapus {{ $d->person_or_label }}"
                                        class="inline-flex items-center justify-center w-9 h-9 rounded border border-light-outline-variant dark:border-dark-outline-variant text-light-error dark:text-dark-error hover:bg-light-error-container/40 dark:hover:bg-dark-error-container/40">
                                    <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection

@push('modals')
<!-- POPUP FORM: Tambah / Edit Hutang / Piutang -->
<div id="debt-modal" class="hidden fixed inset-0 z-40 bg-dark-background/50 flex items-center justify-center p-gutter-md sm:p-gutter-lg overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="debt-modal-title">
    <div class="w-full max-w-md rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg my-auto">
        <header class="flex items-center justify-between gap-gutter-sm">
            <h2 id="debt-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Catat Hutang / Piutang</h2>
            <button type="button" onclick="closeDebtModal()" aria-label="Tutup dialog" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
            </button>
        </header>

        <form id="debt-form" method="POST" action="{{ route('hutang.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <input type="hidden" id="debt-method-field" name="_method" value="" disabled>

            <div class="flex flex-col gap-gutter-xs">
                <label for="d-type" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Jenis Pencatatan</label>
                <select id="d-type" name="type" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                    <option value="hutang">Hutang Saya</option>
                    <option value="piutang">Piutang Orang</option>
                </select>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="d-person" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nama Pihak / Keterangan <span class="text-light-error dark:text-dark-error">*</span></label>
                <input id="d-person" name="person_or_label" type="text" required placeholder="Contoh: Dimas Saputra — Patungan tiket" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <label for="d-amount" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nominal (Rp) <span class="text-light-error dark:text-dark-error">*</span></label>
                    <div class="flex items-center gap-gutter-sm rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background px-gutter-md py-2.5 focus-within:border-emerald-brand">
                        <span class="font-title text-title-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Rp</span>
                        <input id="d-amount" name="amount" type="text" inputmode="numeric" required placeholder="500.000" oninput="formatDebtRp(this)" class="w-full border-0 bg-transparent p-0 font-title text-title-lg tabular-nums text-light-on-surface dark:text-dark-on-surface focus:ring-0">
                    </div>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <label for="d-due" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Jatuh Tempo</label>
                    <input id="d-due" name="due_date" type="date" value="{{ now()->addDays(14)->format('Y-m-d') }}" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md tabular-nums px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                </div>
            </div>

            <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
                <button type="button" onclick="closeDebtModal()" class="px-gutter-md py-2.5 rounded bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-lg">Batal</button>
                <button type="submit" id="debt-submit-btn" class="px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:opacity-90">Simpan</button>
            </footer>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    const debtStoreUrl = @json(route('hutang.store'));
    const debtUpdateTemplate = @json(route('hutang.update', ['debt' => '__ID__']));
    const currentDebtTab = @json($activeTab);

    function formatDebtRp(el) {
        const d = parseInt(String(el.value).replace(/\D/g, ''), 10) || 0;
        el.value = d > 0 ? new Intl.NumberFormat('id-ID').format(d) : '';
    }

    function resetDebtSubmit() {
        const btn = document.getElementById('debt-submit-btn');
        if (!btn) return;
        btn.dataset.submitting = '0';
        btn.disabled = false;
        btn.classList.remove('opacity-60', 'cursor-not-allowed');
    }

    function openCreateDebtModal() {
        const form = document.getElementById('debt-form');
        const methodInput = document.getElementById('debt-method-field');
        form.reset();
        form.action = debtStoreUrl;
        methodInput.value = '';
        methodInput.disabled = true;
        document.getElementById('debt-modal-title').textContent = 'Catat Hutang / Piutang';
        document.getElementById('d-type').value = currentDebtTab;
        document.getElementById('d-due').value = @json(now()->addDays(14)->format('Y-m-d'));
        resetDebtSubmit();
        document.getElementById('debt-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function openEditDebtModal(btn) {
        const form = document.getElementById('debt-form');
        const methodInput = document.getElementById('debt-method-field');
        const id = btn.dataset.id;
        const amountVal = parseInt(btn.dataset.amount || '0', 10);

        form.action = debtUpdateTemplate.replace('__ID__', id);
        methodInput.disabled = false;
        methodInput.value = 'PUT';
        document.getElementById('debt-modal-title').textContent = 'Edit Hutang / Piutang';
        document.getElementById('d-type').value = btn.dataset.type || 'hutang';
        document.getElementById('d-person').value = btn.dataset.person || '';
        document.getElementById('d-amount').value = amountVal > 0 ? new Intl.NumberFormat('id-ID').format(amountVal) : '';
        document.getElementById('d-due').value = btn.dataset.due || '';
        resetDebtSubmit();
        document.getElementById('debt-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function closeDebtModal() {
        document.getElementById('debt-modal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('debt-form');
        if (form) {
            form.addEventListener('submit', function () {
                const btn = document.getElementById('debt-submit-btn');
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