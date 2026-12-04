@extends('layouts.app')

@section('title', 'Laporan Keuangan — PITI')

@section('mobile-action')
    <button type="button" onclick="exportReportExcel()" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-sm hover:opacity-90">
        <i data-lucide="file-spreadsheet" class="w-4 h-4" aria-hidden="true"></i>
        <span>Excel</span>
    </button>
@endsection

@section('content')
<main id="laporan-keuangan" class="flex-1 w-full max-w-6xl mx-auto px-gutter-md sm:px-gutter-lg py-gutter-lg lg:px-gutter-xl lg:py-gutter-xl pb-24 lg:pb-gutter-xl flex flex-col gap-gutter-lg lg:gap-section">
    <!-- Page Header -->
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Laporan Keuangan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-balance">Rekapitulasi performa arus kas bulanan, mingguan, dan tahunan yang tersinkron langsung dengan seluruh transaksi</p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm">
            <form method="GET" action="{{ route('laporan') }}" class="flex flex-wrap items-center gap-gutter-sm">
                <select id="report-group" name="group" onchange="this.form.submit()" aria-label="Pilih jenis rekapitulasi" class="rounded bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface border border-light-outline-variant dark:border-dark-outline-variant font-label text-label-lg pl-gutter-md pr-9 py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                    <option value="monthly" {{ $groupBy === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                    <option value="weekly" {{ $groupBy === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                    <option value="yearly" {{ $groupBy === 'yearly' ? 'selected' : '' }}>Tahunan</option>
                </select>

                <select id="report-period" name="period" onchange="this.form.submit()" aria-label="Pilih periode laporan" class="rounded bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface border border-light-outline-variant dark:border-dark-outline-variant font-label text-label-lg pl-gutter-md pr-9 py-2.5 focus:border-emerald-brand focus:ring-emerald-brand">
                    <option value="all" {{ $period === 'all' ? 'selected' : '' }}>Semua Transaksi</option>
                    <option value="6m" {{ $period === '6m' ? 'selected' : '' }}>6 Bulan Terakhir</option>
                    <option value="q4" {{ $period === 'q4' ? 'selected' : '' }}>Kuartal IV (Okt–Des)</option>
                </select>
            </form>

            <button type="button" onclick="exportReportExcel()" class="hidden lg:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-brand">
                <i data-lucide="file-spreadsheet" class="w-4 h-4" aria-hidden="true"></i>
                <span>Ekspor Excel</span>
            </button>
        </div>
    </section>

    <!-- Summary Cards -->
    <section aria-label="Ringkasan laporan" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Pemasukan</h2>
            <p class="font-headline text-headline-lg text-light-primary dark:text-dark-primary tabular-nums">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $filteredTx->where('type', 'pemasukan')->count() }} transaksi pemasukan</p>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Pengeluaran</h2>
            <p class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $filteredTx->where('type', 'pengeluaran')->count() }} transaksi pengeluaran</p>
        </article>

        <article class="h-full rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-xs">
            <h2 class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Selisih Bersih</h2>
            <p class="font-headline text-headline-lg {{ $netSavings >= 0 ? 'text-light-primary dark:text-dark-primary' : 'text-light-error dark:text-dark-error' }} tabular-nums">{{ $netSavings >= 0 ? '+' : '-' }}Rp {{ number_format(abs($netSavings), 0, ',', '.') }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">Rasio tabungan {{ number_format($savingsRate, 1, ',', '.') }}%</p>
        </article>
    </section>

    <!-- Recap Switcher Tabs -->
    <nav aria-label="Mode rekapitulasi" class="flex flex-wrap items-center gap-gutter-sm">
        <a href="{{ route('laporan', ['group' => 'monthly', 'period' => $period]) }}"
           class="px-gutter-md py-2 rounded font-label text-label-lg transition-colors {{ $groupBy === 'monthly' ? 'bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary' : 'bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low' }}">
            Bulanan
        </a>
        <a href="{{ route('laporan', ['group' => 'weekly', 'period' => $period]) }}"
           class="px-gutter-md py-2 rounded font-label text-label-lg transition-colors {{ $groupBy === 'weekly' ? 'bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary' : 'bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low' }}">
            Mingguan
        </a>
        <a href="{{ route('laporan', ['group' => 'yearly', 'period' => $period]) }}"
           class="px-gutter-md py-2 rounded font-label text-label-lg transition-colors {{ $groupBy === 'yearly' ? 'bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary' : 'bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low' }}">
            Tahunan
        </a>
    </nav>

    <!-- Breakdown Table -->
    <section aria-label="Tabel {{ strtolower($groupMeta['title']) }}" class="rounded-lg bg-light-surface dark:bg-dark-surface border border-light-outline-variant dark:border-dark-outline-variant overflow-hidden">
        <header class="px-gutter-md sm:px-gutter-lg py-gutter-md border-b border-light-outline-variant dark:border-dark-outline-variant flex items-center justify-between gap-gutter-sm">
            <h2 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">{{ $groupMeta['title'] }}</h2>
            <span class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $activeRows->count() }} {{ $groupMeta['unit'] }}</span>
        </header>

        @if ($activeRows->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Belum ada data transaksi untuk periode laporan ini.</p>
                <a href="{{ route('transaksi') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-primary dark:bg-dark-primary text-light-on-primary dark:text-dark-on-primary font-label text-label-lg">
                    <i data-lucide="arrow-left-right" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Catat Transaksi</span>
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60 font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
                            <th class="py-gutter-sm px-gutter-lg">{{ $groupMeta['col'] }}</th>
                            <th class="py-gutter-sm px-gutter-lg text-right">Pemasukan</th>
                            <th class="py-gutter-sm px-gutter-lg text-right">Pengeluaran</th>
                            <th class="py-gutter-sm px-gutter-lg text-right">Selisih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant font-body text-body-md">
                        @foreach ($activeRows as $row)
                            @php $diff = (int) $row['diff']; @endphp
                            <tr class="hover:bg-light-background/70 dark:hover:bg-dark-background/50 transition-colors duration-state-change">
                                <td class="py-gutter-md px-gutter-lg">
                                    <p class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">{{ $row['label'] }}</p>
                                    @if (!empty($row['sublabel']))
                                        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ $row['sublabel'] }}</p>
                                    @endif
                                </td>
                                <td class="py-gutter-md px-gutter-lg text-right text-light-primary dark:text-dark-primary tabular-nums">Rp {{ number_format((int) $row['income'], 0, ',', '.') }}</td>
                                <td class="py-gutter-md px-gutter-lg text-right text-light-on-surface dark:text-dark-on-surface tabular-nums">Rp {{ number_format((int) $row['expense'], 0, ',', '.') }}</td>
                                <td class="py-gutter-md px-gutter-lg text-right font-title text-title-md {{ $diff >= 0 ? 'text-light-primary dark:text-dark-primary' : 'text-light-error dark:text-dark-error' }} tabular-nums">
                                    {{ $diff >= 0 ? '+' : '-' }}Rp {{ number_format(abs($diff), 0, ',', '.') }}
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

@push('scripts')
<script>
    const excelExportMeta = {
        groupBy: @json($groupBy),
        groupTitle: @json($groupMeta['title']),
        colLabel: @json($groupMeta['col']),
        period: @json($period),
        totalIncome: @json($totalIncome),
        totalExpense: @json($totalExpense),
        netSavings: @json($netSavings),
        rows: @json($activeRows),
    };

    function escapeXml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function exportReportExcel() {
        const xOpen = '<' + 'x:';
        const xClose = '</' + 'x:';
        const excelMetaXml =
            '<xml>' +
            xOpen + 'ExcelWorkbook>' + xOpen + 'ExcelWorksheets>' + xOpen + 'ExcelWorksheet>' +
            xOpen + 'Name>Laporan PITI' + xClose + 'Name>' +
            xOpen + 'WorksheetOptions>' + xOpen + 'DisplayGridlines/>' + xClose + 'WorksheetOptions>' +
            xClose + 'ExcelWorksheet>' + xClose + 'ExcelWorksheets>' + xClose + 'ExcelWorkbook>' +
            '</xml>';

        const bodyRowsHtml = excelExportMeta.rows.map((r) => {
            const diffVal = Number(r.diff || 0);
            const diffColor = diffVal >= 0 ? '#047857' : '#b91c1c';
            return `
                <tr>
                    <td style="padding:6px 10px;border:1px solid #d1d5db;">${escapeXml(r.label)}</td>
                    <td style="padding:6px 10px;border:1px solid #d1d5db;">${escapeXml(r.sublabel || '')}</td>
                    <td style="padding:6px 10px;border:1px solid #d1d5db;text-align:right;">${Number(r.income || 0)}</td>
                    <td style="padding:6px 10px;border:1px solid #d1d5db;text-align:right;">${Number(r.expense || 0)}</td>
                    <td style="padding:6px 10px;border:1px solid #d1d5db;text-align:right;color:${diffColor};font-weight:bold;">${diffVal}</td>
                </tr>
            `;
        }).join('');

        const htmlTable = `
            <html xmlns:o="urn:schemas-microsoft-com:office:office"
                  xmlns:x="urn:schemas-microsoft-com:office:excel"
                  xmlns="http://www.w3.org/TR/REC-html40">
            <head>
                <meta charset="UTF-8">
                ${excelMetaXml}
            </head>
            <body>
                <h3>Laporan Keuangan PITI — ${escapeXml(excelExportMeta.groupTitle)}</h3>
                <p>Periode: ${escapeXml(excelExportMeta.period.toUpperCase())}</p>
                <table style="border-collapse:collapse;margin-bottom:16px;">
                    <tr>
                        <th style="padding:6px 10px;border:1px solid #d1d5db;background:#f3f4f6;">Total Pemasukan</th>
                        <th style="padding:6px 10px;border:1px solid #d1d5db;background:#f3f4f6;">Total Pengeluaran</th>
                        <th style="padding:6px 10px;border:1px solid #d1d5db;background:#f3f4f6;">Selisih Bersih</th>
                    </tr>
                    <tr>
                        <td style="padding:6px 10px;border:1px solid #d1d5db;text-align:right;">${Number(excelExportMeta.totalIncome || 0)}</td>
                        <td style="padding:6px 10px;border:1px solid #d1d5db;text-align:right;">${Number(excelExportMeta.totalExpense || 0)}</td>
                        <td style="padding:6px 10px;border:1px solid #d1d5db;text-align:right;">${Number(excelExportMeta.netSavings || 0)}</td>
                    </tr>
                </table>
                <table style="border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th style="padding:6px 10px;border:1px solid #d1d5db;background:#ecfdf5;">${escapeXml(excelExportMeta.colLabel)}</th>
                            <th style="padding:6px 10px;border:1px solid #d1d5db;background:#ecfdf5;">Keterangan</th>
                            <th style="padding:6px 10px;border:1px solid #d1d5db;background:#ecfdf5;">Pemasukan</th>
                            <th style="padding:6px 10px;border:1px solid #d1d5db;background:#ecfdf5;">Pengeluaran</th>
                            <th style="padding:6px 10px;border:1px solid #d1d5db;background:#ecfdf5;">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${bodyRowsHtml}
                    </tbody>
                </table>
            </body>
            </html>
        `;

        const blob = new Blob(['\ufeff', htmlTable], { type: 'application/vnd.ms-excel;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `laporan-keuangan-${excelExportMeta.groupBy}-piti.xls`;
        a.click();
        URL.revokeObjectURL(url);
    }
</script>
@endpush