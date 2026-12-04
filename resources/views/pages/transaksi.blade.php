@extends('layouts.app')

@section('title', 'Transaksi — PITI')

@section('mobile-action')
    <button type="button" onclick="openTxModal()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-sm hover:opacity-90">
        <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
        <span>Catat</span>
    </button>
@endsection

@php
    $txList = ($transactions ?? collect())->where('type', 'pengeluaran')->values();
    $catList = ($categories ?? collect())->where('type', 'pengeluaran')->values();

    $totalKeluar = (int) $txList->sum('amount');
    $jumlahItem = $txList->count();
    $rataRata = $jumlahItem > 0 ? (int) round($totalKeluar / $jumlahItem) : 0;
@endphp

@section('content')
<main id="riwayat-transaksi" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md sm:px-gutter-lg py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl pb-24 lg:pb-gutter-xl flex flex-col gap-gutter-lg lg:gap-section">
    <!-- Page Header -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Riwayat Pengeluaran</h1>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-balance">Kelola catatan pengeluaran harian Anda secara terstruktur. Pemasukan dan gaji dikelola terpisah di menu Pemasukan.</p>
        </div>

        <button type="button" onclick="openTxModal()" class="hidden lg:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
            <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
            <span>Tambah Pengeluaran</span>
        </button>
    </section>

    <!-- Flash / Validation Alerts -->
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
        <div class="rounded-md bg-light-error/10 dark:bg-dark-error/15 border border-light-error dark:border-dark-error px-gutter-md py-3 text-light-error dark:text-dark-error font-body text-body-sm" role="alert">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Summary Strip -->
    <section aria-label="Ringkasan pengeluaran" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Pengeluaran</h2>
            <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Akumulasi pengeluaran tampil</p>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Jumlah Catatan</h2>
            <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ $jumlahItem }} item</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Transaksi pengeluaran tercatat</p>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Rata-rata per Item</h2>
            <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($rataRata, 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Berdasarkan pengeluaran tampil</p>
        </article>
    </section>

    <!-- Filter & Search Card -->
    <section aria-label="Filter pengeluaran" class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md sm:p-gutter-lg">
        <form method="GET" action="{{ route('transaksi') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-end">
            <div class="flex flex-col gap-gutter-xs lg:col-span-2">
                <label for="filter-search" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Cari Keterangan</label>
                <input id="filter-search" name="search" type="text" value="{{ request('search') }}" placeholder="Contoh: Kopi, Listrik, Transportasi..." class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="filter-category" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kategori Pengeluaran</label>
                <select id="filter-category" name="category_id" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                    <option value="all">Semua Kategori</option>
                    @foreach ($catList as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-gutter-xs">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-light-primary-container dark:bg-dark-primary-container text-light-on-primary-container dark:text-dark-on-primary-container font-label text-label-lg hover:opacity-90">
                    <i data-lucide="filter" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Terapkan</span>
                </button>
                @if (request()->hasAny(['search', 'category_id', 'sort']))
                    <a href="{{ route('transaksi') }}" class="px-gutter-md py-2.5 rounded border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface-variant dark:text-dark-on-surface-variant font-label text-label-sm hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <!-- Transactions Table -->
    <section aria-label="Daftar pengeluaran" class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant overflow-hidden">
        <header class="px-gutter-md sm:px-gutter-lg py-gutter-md border-b border-light-outline-variant dark:border-dark-outline-variant flex items-center justify-between gap-gutter-sm">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Daftar Pengeluaran ({{ $txList->count() }})</h2>
        </header>

        @if ($txList->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Belum ada pengeluaran tercatat di database.</p>
                <button type="button" onclick="openTxModal()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-light-on-primary font-label text-label-lg">
                    <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Tambah Pengeluaran Pertama</span>
                </button>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60 font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            <th class="py-gutter-sm px-gutter-lg">Keterangan</th>
                            <th class="py-gutter-sm px-gutter-md">Kategori</th>
                            <th class="py-gutter-sm px-gutter-md">Tanggal</th>
                            <th class="py-gutter-sm px-gutter-md text-right">Nominal</th>
                            <th class="py-gutter-sm px-gutter-lg text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant font-body text-body-md">
                        @foreach ($txList as $tx)
                            @php
                                $txPayload = [
                                    'id' => $tx->id,
                                    'type' => 'pengeluaran',
                                    'title' => $tx->title,
                                    'amount' => (int) $tx->amount,
                                    'category_id' => $tx->category_id,
                                    'transaction_date' => optional($tx->transaction_date)->format('Y-m-d') ?? now()->format('Y-m-d'),
                                    'note' => $tx->note ?? '',
                                ];
                            @endphp
                            <tr class="hover:bg-light-background/70 dark:hover:bg-dark-background/50 transition-colors duration-state-change">
                                <td class="py-gutter-md px-gutter-lg">
                                    <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">{{ $tx->title }}</p>
                                    @if ($tx->note)
                                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant truncate max-w-xs">{{ $tx->note }}</p>
                                    @endif
                                </td>
                                <td class="py-gutter-md px-gutter-md">
                                    <span class="inline-flex items-center px-gutter-sm py-0.5 rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low text-light-on-surface dark:text-dark-on-surface font-label text-label-sm">
                                        {{ $tx->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>
                                <td class="py-gutter-md px-gutter-md text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums whitespace-nowrap">
                                    {{ optional($tx->transaction_date)->format('d M Y') }}
                                </td>
                                <td class="py-gutter-md px-gutter-md text-right font-title text-title-md text-light-on-surface dark:text-dark-on-surface tabular-nums whitespace-nowrap">
                                    -Rp {{ number_format((int) $tx->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-gutter-md px-gutter-lg text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-gutter-xs">
                                        <button type="button" onclick='openEditTxModal(@json($txPayload))' aria-label="Edit {{ $tx->title }}" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                                            <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('transaksi.destroy', $tx) }}"
                                              class="inline"
                                              data-confirm-delete="true"
                                              data-confirm-title="Hapus Pengeluaran"
                                              data-confirm-item="{{ $tx->title }}"
                                              data-confirm-message="Apakah Anda yakin ingin menghapus catatan pengeluaran berikut?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ $tx->title }}" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-error dark:text-dark-error hover:bg-light-error/10">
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
        @endif
    </section>
</main>
@endsection

@push('modals')
<!-- POPUP FORM: Tambah / Edit Pengeluaran -->
<div id="tx-modal" class="hidden fixed inset-0 z-40 bg-dark-background/50 flex items-center justify-center p-gutter-md sm:p-gutter-lg overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="tx-modal-title">
    <div class="w-full max-w-md rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg my-auto">
        <header class="flex items-center justify-between gap-gutter-sm">
            <h2 id="tx-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Catat Pengeluaran</h2>
            <button type="button" onclick="closeTxModal()" aria-label="Tutup dialog" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
            </button>
        </header>

        <form id="tx-form" method="POST" action="{{ route('transaksi.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <input type="hidden" id="tx-method-field" name="_method" value="POST" disabled>
            <input type="hidden" id="tx-type" name="type" value="pengeluaran">

            <div class="flex flex-col gap-gutter-xs">
                <label for="tx-amount" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Nominal (Rp) <span class="text-light-error dark:text-dark-error">*</span></label>
                <div class="flex items-center gap-gutter-sm rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background px-gutter-md py-2.5 focus-within:border-emerald-brand">
                    <span class="font-title text-title-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Rp</span>
                    <input id="tx-amount" name="amount" type="text" inputmode="numeric" required placeholder="100.000" oninput="formatTxRp(this)" class="w-full border-0 bg-transparent p-0 font-title text-title-lg tabular-nums text-light-on-surface dark:text-dark-on-surface focus:ring-0">
                </div>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="tx-title" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Keterangan <span class="text-light-error dark:text-dark-error">*</span></label>
                <input id="tx-title" name="title" type="text" required placeholder="Contoh: Belanja bulanan" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-xs">
                    <label for="tx-category" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Kategori Pengeluaran</label>
                    <button type="button" onclick="toggleQuickCategoryBox()" class="font-label text-label-sm text-light-primary dark:text-dark-primary hover:underline">+ Kategori Baru</button>
                </div>
                <select id="tx-category" name="category_id" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($catList as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>

                <!-- Box Tambah Kategori Cepat -->
                <div id="quick-cat-box" class="hidden mt-1.5 p-gutter-sm rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background flex flex-col gap-gutter-xs">
                    <p class="font-label text-label-sm text-light-on-surface dark:text-dark-on-surface">Tambah Kategori Pengeluaran</p>
                    <div class="flex items-center gap-gutter-xs">
                        <input id="quick-cat-name" type="text" placeholder="Nama kategori..." class="flex-1 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface font-body text-body-sm px-gutter-sm py-2">
                        <button type="button" onclick="saveQuickCategory()" class="px-gutter-md py-2 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-sm">Simpan</button>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="tx-date" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Tanggal</label>
                <input id="tx-date" name="transaction_date" type="date" value="{{ now()->format('Y-m-d') }}" class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md tabular-nums px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="tx-note" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Catatan (Opsional)</label>
                <input id="tx-note" name="note" type="text" placeholder="Catatan tambahan..." class="w-full rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-body text-body-md px-gutter-md py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
            </div>

            <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant dark:border-dark-outline-variant">
                <button type="button" onclick="closeTxModal()" class="px-gutter-md py-2.5 rounded bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-lg">Batal</button>
                <button type="submit" id="tx-submit-btn" class="px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg hover:opacity-90">Simpan Pengeluaran</button>
            </footer>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    const storeTxUrl = @json(route('transaksi.store'));
    const updateTxBaseUrl = @json(url('/transaksi'));
    const quickCatUrl = @json(route('transaksi.kategori-cepat'));
    const csrfToken = @json(csrf_token());

    function formatTxRp(el) {
        const digits = parseInt(String(el.value).replace(/\D/g, ''), 10) || 0;
        el.value = digits > 0 ? new Intl.NumberFormat('id-ID').format(digits) : '';
    }

    function resetTxSubmitBtn() {
        const btn = document.getElementById('tx-submit-btn');
        if (!btn) return;
        btn.dataset.submitting = '0';
        btn.disabled = false;
        btn.classList.remove('opacity-60', 'cursor-not-allowed');
    }

    function toggleQuickCategoryBox() {
        const box = document.getElementById('quick-cat-box');
        box.classList.toggle('hidden');
        if (!box.classList.contains('hidden')) {
            document.getElementById('quick-cat-name').focus();
        }
    }

    async function saveQuickCategory() {
        const nameInput = document.getElementById('quick-cat-name');
        const categorySelect = document.getElementById('tx-category');
        const name = nameInput.value.trim();

        if (!name) return;

        const res = await fetch(quickCatUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                name: name,
                type: 'pengeluaran',
            }),
        });

        if (res.ok) {
            const created = await res.json();
            const option = new Option(created.name, created.id, true, true);
            categorySelect.add(option);
            categorySelect.value = created.id;
            nameInput.value = '';
            document.getElementById('quick-cat-box').classList.add('hidden');
        }
    }

    function openTxModal() {
        const form = document.getElementById('tx-form');
        const methodField = document.getElementById('tx-method-field');
        form.reset();
        resetTxSubmitBtn();
        document.getElementById('quick-cat-box').classList.add('hidden');
        form.action = storeTxUrl;
        methodField.value = 'POST';
        methodField.disabled = true;
        document.getElementById('tx-type').value = 'pengeluaran';

        document.getElementById('tx-modal-title').textContent = 'Catat Pengeluaran';
        document.getElementById('tx-submit-btn').textContent = 'Simpan Pengeluaran';
        document.getElementById('tx-date').value = @json(now()->format('Y-m-d'));
        document.getElementById('tx-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function openEditTxModal(tx) {
        const form = document.getElementById('tx-form');
        const methodField = document.getElementById('tx-method-field');
        resetTxSubmitBtn();
        document.getElementById('quick-cat-box').classList.add('hidden');
        form.action = `${updateTxBaseUrl}/${tx.id}`;
        methodField.disabled = false;
        methodField.value = 'PUT';

        document.getElementById('tx-modal-title').textContent = 'Edit Pengeluaran';
        document.getElementById('tx-submit-btn').textContent = 'Perbarui Pengeluaran';
        document.getElementById('tx-type').value = 'pengeluaran';
        document.getElementById('tx-amount').value = new Intl.NumberFormat('id-ID').format(tx.amount || 0);
        document.getElementById('tx-title').value = tx.title || '';
        document.getElementById('tx-category').value = tx.category_id || '';
        document.getElementById('tx-date').value = tx.transaction_date || @json(now()->format('Y-m-d'));
        document.getElementById('tx-note').value = tx.note || '';

        document.getElementById('tx-modal').classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
    }

    function closeTxModal() {
        document.getElementById('tx-modal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const txForm = document.getElementById('tx-form');
        if (txForm) {
            txForm.addEventListener('submit', function () {
                const btn = document.getElementById('tx-submit-btn');
                if (!btn) return;
                if (btn.dataset.submitting === '1') {
                    return false;
                }
                btn.dataset.submitting = '1';
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
            });
        }
    });
</script>
@endpush