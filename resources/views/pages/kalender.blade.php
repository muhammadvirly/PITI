@extends('layouts.app')

@section('title', 'Kalender Keuangan — PITI')

@section('content')
<main id="kalender-keuangan" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md sm:px-gutter-lg py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl pb-24 lg:pb-gutter-xl flex flex-col gap-gutter-lg lg:gap-section">
    <!-- Page Header -->
    <section class="flex flex-col gap-gutter-xs">
        <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Kalender Keuangan</h1>
        <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-balance">Klik tanggal pada kalender untuk melihat detail harian, atau beralih ke tampilan mingguan, bulanan, dan tahunan</p>
    </section>

    <!-- Toolbar: Harian / Mingguan / Bulanan / Tahunan + Navigasi Bulan/Tahun -->
    <section class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-md">
        <div class="inline-flex flex-wrap items-center p-1 rounded-md bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant" role="tablist" aria-label="Mode tampilan kalender">
            <button type="button" id="view-btn-harian" onclick="setCalendarView('harian')" role="tab" aria-selected="false" class="px-gutter-md py-2 rounded font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface">
                Harian
            </button>
            <button type="button" id="view-btn-mingguan" onclick="setCalendarView('mingguan')" role="tab" aria-selected="false" class="px-gutter-md py-2 rounded font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface">
                Mingguan
            </button>
            <button type="button" id="view-btn-bulan" onclick="setCalendarView('bulan')" role="tab" aria-selected="true" class="px-gutter-md py-2 rounded font-label text-label-sm bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface">
                Bulanan
            </button>
            <button type="button" id="view-btn-tahunan" onclick="setCalendarView('tahunan')" role="tab" aria-selected="false" class="px-gutter-md py-2 rounded font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface">
                Tahunan
            </button>
        </div>

        <form method="GET" action="{{ route('kalender') }}" class="flex flex-wrap items-center gap-gutter-xs">
            <a href="{{ route('kalender', ['month' => $prevMonthStr]) }}"
               aria-label="Bulan sebelumnya"
               class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                <i data-lucide="chevron-left" class="w-4 h-4" aria-hidden="true"></i>
            </a>

            <input type="month"
                   id="cal-month-picker"
                   name="month"
                   value="{{ $activeMonth }}"
                   onchange="this.form.submit()"
                   aria-label="Pilih bulan dan tahun"
                   class="rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface font-label text-label-sm tabular-nums px-gutter-md py-2 focus:border-emerald-brand focus:ring-emerald-brand">

            <a href="{{ route('kalender', ['month' => $nextMonthStr]) }}"
               aria-label="Bulan berikutnya"
               class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">
                <i data-lucide="chevron-right" class="w-4 h-4" aria-hidden="true"></i>
            </a>
        </form>
    </section>

    <!-- Main Grid -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <!-- Left Area -->
        <article class="lg:col-span-8 rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <div>
                    <h2 id="calendar-panel-title" class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">{{ $monthLabel }}</h2>
                    <p id="calendar-panel-subtitle" class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums"></p>
                </div>
                <div class="flex items-center gap-gutter-md font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-brand"></span>
                        Pemasukan
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-light-error dark:bg-dark-error"></span>
                        Pengeluaran
                    </span>
                </div>
            </header>

            <!-- Tampilan Bulanan (Grid Kalender Interaktif) -->
            <div id="view-panel-bulan" class="flex flex-col gap-gutter-xs">
                <div class="grid grid-cols-7 gap-gutter-xs text-center font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant pb-1">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                </div>
                <div id="calendar-days" class="grid grid-cols-7 gap-gutter-xs">
                    <!-- Rendered by JS -->
                </div>
            </div>

            <!-- Tampilan Harian -->
            <div id="view-panel-harian" class="hidden flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <p id="daily-heading" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface tabular-nums"></p>
                    <button type="button" onclick="setCalendarView('bulan')" class="font-label text-label-sm text-light-primary dark:text-dark-primary hover:underline">Pilih tanggal di kalender</button>
                </div>
                <ul id="daily-view-list" class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant border border-light-outline-variant dark:border-dark-outline-variant rounded-md px-gutter-md">
                    <!-- Rendered by JS -->
                </ul>
            </div>

            <!-- Tampilan Mingguan -->
            <div id="view-panel-mingguan" class="hidden flex flex-col gap-gutter-sm">
                <p id="weekly-range-label" class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums"></p>
                <div id="weekly-view-list" class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant border border-light-outline-variant dark:border-dark-outline-variant rounded-md overflow-hidden">
                    <!-- Rendered by JS -->
                </div>
            </div>

            <!-- Tampilan Tahunan -->
            <div id="view-panel-tahunan" class="hidden flex flex-col gap-gutter-sm">
                <p id="yearly-summary-label" class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums"></p>
                <div id="yearly-view-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-gutter-sm">
                    <!-- Rendered by JS -->
                </div>
            </div>
        </article>

        <!-- Right Column: Detail Tanggal Terpilih saat diklik -->
        <aside class="lg:col-span-4 rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex flex-col gap-1">
                <h2 id="selected-date-label" class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface tabular-nums"></h2>
                <p id="selected-date-summary" class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums"></p>
            </header>

            <ul id="day-tx-list" class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
                <!-- Rendered by JS -->
            </ul>
        </aside>
    </section>
</main>
@endsection

@push('scripts')
<script>
    const allCalendarTx = @json($allTx);
    const activeMonthStr = @json($activeMonth);
    const todayDateStr = @json($todayStr);
    const monthNamesId = @json($monthNames);
    const monthShortId = @json($monthShortNames);

    const [calYearNum, calMonthNum] = activeMonthStr.split('-').map(Number);

    let selectedDateStr = @json($selectedDate);
    let currentCalView = 'bulan';

    const formatRp = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(Number(n) || 0));

    function parseLocalDate(dStr) {
        const [y, m, d] = dStr.split('-').map(Number);
        return new Date(y, m - 1, d);
    }

    function toIsoDate(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function formatReadableDate(dStr) {
        const dt = parseLocalDate(dStr);
        return `${dt.getDate()} ${monthShortId[dt.getMonth() + 1] || ''} ${dt.getFullYear()}`;
    }

    function setCalendarView(view) {
        currentCalView = view;

        ['harian', 'mingguan', 'bulan', 'tahunan'].forEach((v) => {
            const btn = document.getElementById(`view-btn-${v}`);
            const panel = document.getElementById(`view-panel-${v}`);
            const active = v === view;

            if (btn) {
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
                btn.className = active
                    ? 'px-gutter-md py-2 rounded font-label text-label-sm bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface'
                    : 'px-gutter-md py-2 rounded font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface';
            }

            if (panel) {
                panel.classList.toggle('hidden', !active);
            }
        });

        renderActiveView();
    }

    function selectCalendarDate(dStr, switchToDaily = false) {
        selectedDateStr = dStr;
        if (switchToDaily) {
            setCalendarView('harian');
            return;
        }
        renderActiveView();
    }

    function renderMonthCalendar() {
        const firstDay = new Date(calYearNum, calMonthNum - 1, 1);
        const daysInMonth = new Date(calYearNum, calMonthNum, 0).getDate();
        const startOffset = (firstDay.getDay() + 6) % 7;

        const mTx = allCalendarTx.filter((t) => t.ym === activeMonthStr);
        const mInc = mTx.filter((t) => t.type === 'pemasukan').reduce((s, t) => s + t.amount, 0);
        const mExp = mTx.filter((t) => t.type === 'pengeluaran').reduce((s, t) => s + t.amount, 0);

        document.getElementById('calendar-panel-title').textContent = `${monthNamesId[calMonthNum]} ${calYearNum}`;
        document.getElementById('calendar-panel-subtitle').textContent =
            `${mTx.length} transaksi bulan ini • Masuk ${formatRp(mInc)} • Keluar ${formatRp(mExp)}`;

        const container = document.getElementById('calendar-days');
        let html = '';

        for (let i = 0; i < startOffset; i++) {
            html += `<div class="h-16 rounded border border-transparent"></div>`;
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const dStr = `${calYearNum}-${String(calMonthNum).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            const dayItems = allCalendarTx.filter((t) => t.date === dStr);
            const hasInc = dayItems.some((t) => t.type === 'pemasukan');
            const hasExp = dayItems.some((t) => t.type === 'pengeluaran');
            const isSelected = dStr === selectedDateStr;
            const isToday = dStr === todayDateStr;

            const boxCls = isSelected
                ? 'bg-light-primary-container dark:bg-dark-primary-container border-emerald-brand text-light-on-primary-container dark:text-dark-on-primary-container'
                : 'bg-light-background dark:bg-dark-background border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low';

            html += `
                <button type="button" onclick="selectCalendarDate('${dStr}', false)" class="h-16 rounded border ${boxCls} p-1.5 flex flex-col justify-between items-start transition-colors duration-state-change">
                    <span class="font-label text-label-sm tabular-nums ${isToday ? 'font-bold text-emerald-brand' : ''}">${day}</span>
                    <div class="flex items-center gap-1">
                        ${hasInc ? '<span class="w-1.5 h-1.5 rounded-full bg-emerald-brand"></span>' : ''}
                        ${hasExp ? '<span class="w-1.5 h-1.5 rounded-full bg-light-error dark:bg-dark-error"></span>' : ''}
                    </div>
                </button>
            `;
        }

        container.innerHTML = html;
    }

    function renderDailyView() {
        const items = allCalendarTx.filter((t) => t.date === selectedDateStr);
        const inc = items.filter((t) => t.type === 'pemasukan').reduce((s, t) => s + t.amount, 0);
        const exp = items.filter((t) => t.type === 'pengeluaran').reduce((s, t) => s + t.amount, 0);

        document.getElementById('calendar-panel-title').textContent = `Harian — ${formatReadableDate(selectedDateStr)}`;
        document.getElementById('calendar-panel-subtitle').textContent =
            `${items.length} transaksi • Masuk ${formatRp(inc)} • Keluar ${formatRp(exp)}`;
        document.getElementById('daily-heading').textContent = `Daftar Transaksi ${formatReadableDate(selectedDateStr)}`;

        const listEl = document.getElementById('daily-view-list');
        if (items.length === 0) {
            listEl.innerHTML = `<li class="py-gutter-lg text-center font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Belum ada transaksi pada tanggal ${selectedDateStr}.</li>`;
            return;
        }

        listEl.innerHTML = items.map((t) => {
            const isInc = t.type === 'pemasukan';
            return `
                <li class="py-gutter-sm flex items-center justify-between gap-gutter-sm">
                    <div class="min-w-0">
                        <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">${t.title}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">${t.category}${t.note ? ' • ' + t.note : ''}</p>
                    </div>
                    <span class="font-title text-title-md ${isInc ? 'text-light-primary dark:text-dark-primary' : 'text-light-on-surface dark:text-dark-on-surface'} tabular-nums shrink-0">
                        ${isInc ? '+' : '-'}${formatRp(t.amount)}
                    </span>
                </li>
            `;
        }).join('');
    }

    function renderWeeklyView() {
        const base = parseLocalDate(selectedDateStr);
        const dayOffset = (base.getDay() + 6) % 7;
        const monday = new Date(base.getFullYear(), base.getMonth(), base.getDate() - dayOffset);
        const sunday = new Date(monday.getFullYear(), monday.getMonth(), monday.getDate() + 6);

        const weekStartIso = toIsoDate(monday);
        const weekEndIso = toIsoDate(sunday);
        const weekTx = allCalendarTx.filter((t) => t.date >= weekStartIso && t.date <= weekEndIso);
        const wInc = weekTx.filter((t) => t.type === 'pemasukan').reduce((s, t) => s + t.amount, 0);
        const wExp = weekTx.filter((t) => t.type === 'pengeluaran').reduce((s, t) => s + t.amount, 0);

        document.getElementById('calendar-panel-title').textContent = `Mingguan (${formatReadableDate(weekStartIso)} – ${formatReadableDate(weekEndIso)})`;
        document.getElementById('calendar-panel-subtitle').textContent =
            `${weekTx.length} transaksi • Masuk ${formatRp(wInc)} • Keluar ${formatRp(wExp)}`;
        document.getElementById('weekly-range-label').textContent =
            `Klik hari mana pun untuk melihat detail harian pada panel kanan.`;

        const dayShorts = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        let html = '';

        for (let i = 0; i < 7; i++) {
            const dObj = new Date(monday.getFullYear(), monday.getMonth(), monday.getDate() + i);
            const dStr = toIsoDate(dObj);
            const dItems = allCalendarTx.filter((t) => t.date === dStr);
            const dInc = dItems.filter((t) => t.type === 'pemasukan').reduce((s, t) => s + t.amount, 0);
            const dExp = dItems.filter((t) => t.type === 'pengeluaran').reduce((s, t) => s + t.amount, 0);
            const isSel = dStr === selectedDateStr;

            html += `
                <button type="button" onclick="selectCalendarDate('${dStr}', false)" class="w-full text-left p-gutter-md flex items-center justify-between gap-gutter-md transition-colors ${isSel ? 'bg-light-primary-container/50 dark:bg-dark-primary-container/50' : 'bg-light-background dark:bg-dark-background hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low'}">
                    <div>
                        <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface tabular-nums">${dayShorts[i]}, ${formatReadableDate(dStr)}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">${dItems.length} transaksi</p>
                    </div>
                    <div class="text-right tabular-nums">
                        <p class="font-label text-label-sm text-light-primary dark:text-dark-primary">+${formatRp(dInc)}</p>
                        <p class="font-label text-label-sm text-light-error dark:text-dark-error">-${formatRp(dExp)}</p>
                    </div>
                </button>
            `;
        }

        document.getElementById('weekly-view-list').innerHTML = html;
    }

    function renderYearlyView() {
        const targetYear = parseLocalDate(selectedDateStr).getFullYear();
        const yearTx = allCalendarTx.filter((t) => t.year === targetYear);
        const yInc = yearTx.filter((t) => t.type === 'pemasukan').reduce((s, t) => s + t.amount, 0);
        const yExp = yearTx.filter((t) => t.type === 'pengeluaran').reduce((s, t) => s + t.amount, 0);

        document.getElementById('calendar-panel-title').textContent = `Tahunan — ${targetYear}`;
        document.getElementById('calendar-panel-subtitle').textContent =
            `${yearTx.length} transaksi sepanjang ${targetYear} • Masuk ${formatRp(yInc)} • Keluar ${formatRp(yExp)}`;
        document.getElementById('yearly-summary-label').textContent =
            `Rekap bulanan tahun ${targetYear}. Klik bulan untuk membuka kalender bulanan tersebut.`;

        let html = '';
        for (let m = 1; m <= 12; m++) {
            const ymStr = `${targetYear}-${String(m).padStart(2, '0')}`;
            const mItems = yearTx.filter((t) => t.ym === ymStr);
            const mInc = mItems.filter((t) => t.type === 'pemasukan').reduce((s, t) => s + t.amount, 0);
            const mExp = mItems.filter((t) => t.type === 'pengeluaran').reduce((s, t) => s + t.amount, 0);
            const diff = mInc - mExp;

            html += `
                <a href="{{ route('kalender') }}?month=${ymStr}" class="rounded-md border border-light-outline-variant dark:border-dark-outline-variant bg-light-background dark:bg-dark-background hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low p-gutter-md flex flex-col gap-gutter-xs transition-colors">
                    <div class="flex items-center justify-between gap-gutter-xs">
                        <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">${monthNamesId[m]}</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">${mItems.length} tx</span>
                    </div>
                    <p class="font-label text-label-sm text-light-primary dark:text-dark-primary tabular-nums">+${formatRp(mInc)}</p>
                    <p class="font-label text-label-sm text-light-error dark:text-dark-error tabular-nums">-${formatRp(mExp)}</p>
                    <p class="font-body text-body-sm ${diff >= 0 ? 'text-light-on-surface dark:text-dark-on-surface' : 'text-light-error dark:text-dark-error'} tabular-nums pt-0.5 border-t border-light-outline-variant/60 dark:border-dark-outline-variant/60">
                        Selisih: ${diff >= 0 ? '+' : '-'}${formatRp(diff)}
                    </p>
                </a>
            `;
        }

        document.getElementById('yearly-view-grid').innerHTML = html;
    }

    function renderSelectedDayDetails() {
        document.getElementById('selected-date-label').textContent = formatReadableDate(selectedDateStr);

        const items = allCalendarTx.filter((t) => t.date === selectedDateStr);
        const listEl = document.getElementById('day-tx-list');

        if (items.length === 0) {
            document.getElementById('selected-date-summary').textContent = 'Belum ada transaksi tercatat';
            listEl.innerHTML = `<li class="py-gutter-lg text-center font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Tidak ada transaksi pada tanggal ini.</li>`;
            return;
        }

        const inc = items.filter((t) => t.type === 'pemasukan').reduce((s, t) => s + t.amount, 0);
        const exp = items.filter((t) => t.type === 'pengeluaran').reduce((s, t) => s + t.amount, 0);
        document.getElementById('selected-date-summary').textContent = `${items.length} transaksi • Masuk ${formatRp(inc)} • Keluar ${formatRp(exp)}`;

        listEl.innerHTML = items.map((t) => {
            const isInc = t.type === 'pemasukan';
            return `
                <li class="py-gutter-sm first:pt-0 last:pb-0 flex items-center justify-between gap-gutter-sm">
                    <div class="min-w-0">
                        <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">${t.title}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">${t.category}</p>
                    </div>
                    <span class="font-title text-title-md ${isInc ? 'text-light-primary dark:text-dark-primary' : 'text-light-on-surface dark:text-dark-on-surface'} tabular-nums shrink-0">
                        ${isInc ? '+' : '-'}${formatRp(t.amount)}
                    </span>
                </li>
            `;
        }).join('');
    }

    function renderActiveView() {
        renderMonthCalendar();
        if (currentCalView === 'harian') renderDailyView();
        if (currentCalView === 'mingguan') renderWeeklyView();
        if (currentCalView === 'tahunan') renderYearlyView();
        renderSelectedDayDetails();
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderActiveView();
    });
</script>
@endpush