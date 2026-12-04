<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Debt;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\UserStarterDataService;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PitiController extends Controller
{
    private function userId(): int
    {
        return (int) auth()->id();
    }

    private function parseRupiah(mixed $value): int
    {
        return (int) preg_replace('/\D/', '', (string) $value);
    }

    private function ensureOwned(Model $model): void
    {
        abort_if((int) $model->getAttribute('user_id') !== $this->userId(), 404);
    }

    /**
     * @return array<int, mixed>
     */
    private function walletRule(): array
    {
        return ['nullable', Rule::exists('wallets', 'id')->where('user_id', $this->userId())];
    }

    /**
     * @return array<int, mixed>
     */
    private function categoryRule(): array
    {
        return ['nullable', Rule::exists('categories', 'id')->where('user_id', $this->userId())];
    }

    private function parseTxDate(Transaction $tx): ?Carbon
    {
        if (empty($tx->transaction_date)) {
            return null;
        }

        return $tx->transaction_date instanceof CarbonInterface
            ? Carbon::instance($tx->transaction_date->toDateTime())
            : Carbon::parse($tx->transaction_date);
    }

    private function resolveValidMonth(?string $month): string
    {
        $month = (string) $month;

        return preg_match('/^\d{4}-\d{2}$/', $month) ? $month : now()->format('Y-m');
    }

    public function ringkasan(Request $request): View
    {
        $userId = $this->userId();
        UserStarterDataService::ensureForUser($userId);

        $activeMonth = $this->resolveValidMonth($request->get('month'));
        $month = $activeMonth;

        $expenseRange = $request->get('expense_range', 'bulan');
        if (!in_array($expenseRange, ['hari', 'minggu', 'bulan', 'tahun'], true)) {
            $expenseRange = 'bulan';
        }

        $anchorDate = Carbon::now();
        if ($activeMonth !== $anchorDate->format('Y-m')) {
            $candidate = Carbon::createFromFormat('Y-m', $activeMonth);
            if ($candidate !== false) {
                $anchorDate = $candidate->copy()->endOfMonth();
            }
        }

        $totalSaldo = (int) Wallet::where('user_id', $userId)->sum('balance');

        $monthlyTx = Transaction::with(['category', 'wallet'])
            ->where('user_id', $userId)
            ->where('transaction_date', 'like', $activeMonth . '%')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $latestTx = Transaction::with(['category', 'wallet'])
            ->where('user_id', $userId)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();
        $recentTransactions = $latestTx;

        $allExpenseTx = Transaction::with('category')
            ->where('user_id', $userId)
            ->where('type', 'pengeluaran')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $dayStart = $anchorDate->copy()->startOfDay();
        $dayEnd = $anchorDate->copy()->endOfDay();
        $weekStart = $anchorDate->copy()->startOfWeek(CarbonInterface::MONDAY);
        $weekEnd = $anchorDate->copy()->endOfWeek(CarbonInterface::SUNDAY);
        $monthStart = $anchorDate->copy()->startOfMonth();
        $monthEnd = $anchorDate->copy()->endOfMonth();
        $yearStart = $anchorDate->copy()->startOfYear();
        $yearEnd = $anchorDate->copy()->endOfYear();

        $filterExpensesBetween = fn (Carbon $start, Carbon $end) => $allExpenseTx->filter(function ($tx) use ($start, $end) {
            $dt = $this->parseTxDate($tx);

            return $dt !== null && $dt->betweenIncluded($start, $end);
        })->values();

        $dayExpenseTx = $filterExpensesBetween($dayStart, $dayEnd);
        $weekExpenseTx = $filterExpensesBetween($weekStart, $weekEnd);
        $monthExpenseTx = $filterExpensesBetween($monthStart, $monthEnd);
        $yearExpenseTx = $filterExpensesBetween($yearStart, $yearEnd);

        $expensePeriods = [
            'hari' => [
                'label' => 'Hari Ini',
                'sublabel' => $dayStart->format('d M Y'),
                'period_param' => 'hari',
                'amount' => (int) $dayExpenseTx->sum('amount'),
                'count' => $dayExpenseTx->count(),
                'tx' => $dayExpenseTx,
            ],
            'minggu' => [
                'label' => 'Minggu Ini',
                'sublabel' => $weekStart->format('d M') . ' – ' . $weekEnd->format('d M Y'),
                'period_param' => 'minggu',
                'amount' => (int) $weekExpenseTx->sum('amount'),
                'count' => $weekExpenseTx->count(),
                'tx' => $weekExpenseTx,
            ],
            'bulan' => [
                'label' => 'Bulan Ini',
                'sublabel' => $monthStart->format('M Y'),
                'period_param' => 'bulan',
                'amount' => (int) $monthExpenseTx->sum('amount'),
                'count' => $monthExpenseTx->count(),
                'tx' => $monthExpenseTx,
            ],
            'tahun' => [
                'label' => 'Tahun Ini',
                'sublabel' => 'Tahun ' . $yearStart->format('Y'),
                'period_param' => 'tahun',
                'amount' => (int) $yearExpenseTx->sum('amount'),
                'count' => $yearExpenseTx->count(),
                'tx' => $yearExpenseTx,
            ],
        ];

        $selectedExpenseMeta = $expensePeriods[$expenseRange];
        $selectedExpenseTotal = $selectedExpenseMeta['amount'];
        $selectedExpenseTx = $selectedExpenseMeta['tx'];

        $totalPemasukan = (int) $monthlyTx->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = (int) $monthlyTx->where('type', 'pengeluaran')->sum('amount');
        $sisaUang = $totalPemasukan - $totalPengeluaran;

        $pemasukan = $totalPemasukan;
        $pengeluaran = $totalPengeluaran;
        $sisa = $sisaUang;

        $totalTabungan = (int) SavingsGoal::where('user_id', $userId)->sum('saved_amount');
        $totalTargetTabungan = (int) SavingsGoal::where('user_id', $userId)->sum('target_amount');

        $expPct = $totalPemasukan > 0 ? round(($totalPengeluaran / $totalPemasukan) * 100, 1) : 0;
        $remPct = $totalPemasukan > 0 ? max(0, round((($totalPemasukan - $totalPengeluaran) / $totalPemasukan) * 100, 1)) : 0;

        $topCategories = $selectedExpenseTx
            ->groupBy(fn ($t) => $t->category_id ?? 0)
            ->map(function ($items) use ($selectedExpenseTotal) {
                $first = $items->first();
                $amount = (int) $items->sum('amount');
                $pct = $selectedExpenseTotal > 0 ? round(($amount / $selectedExpenseTotal) * 100, 1) : 0;

                return [
                    'name' => $first?->category?->name ?? 'Tanpa Kategori',
                    'amount' => $amount,
                    'count' => $items->count(),
                    'pct' => $pct,
                ];
            })
            ->sortByDesc('amount')
            ->values()
            ->take(5);

        $budgets = Budget::with('category')
            ->where('user_id', $userId)
            ->where('month', $activeMonth)
            ->get()
            ->map(function ($budget) use ($monthlyTx) {
                $spent = (int) $monthlyTx
                    ->where('type', 'pengeluaran')
                    ->where('category_id', $budget->category_id)
                    ->sum('amount');
                $pct = $budget->limit_amount > 0 ? min(100, round(($spent / $budget->limit_amount) * 100)) : 0;

                return [
                    'id' => $budget->id,
                    'category_name' => $budget->category?->name ?? 'Kategori',
                    'spent' => $spent,
                    'limit' => $budget->limit_amount,
                    'pct' => $pct,
                ];
            });

        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        $wallets = Wallet::where('user_id', $userId)->orderBy('name')->get();

        return view('pages.ringkasan', compact(
            'month',
            'activeMonth',
            'expenseRange',
            'expensePeriods',
            'selectedExpenseMeta',
            'selectedExpenseTotal',
            'totalSaldo',
            'pemasukan',
            'pengeluaran',
            'sisa',
            'totalPemasukan',
            'totalPengeluaran',
            'sisaUang',
            'totalTabungan',
            'totalTargetTabungan',
            'expPct',
            'remPct',
            'latestTx',
            'recentTransactions',
            'topCategories',
            'budgets',
            'categories',
            'wallets'
        ));
    }

    public function pemasukan(): View
    {
        $userId = $this->userId();
        UserStarterDataService::ensureForUser($userId);

        $incomes = Transaction::with('category')
            ->where('user_id', $userId)
            ->where('type', 'pemasukan')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $wallets = Wallet::where('user_id', $userId)->orderBy('name')->get();

        return view('pages.pemasukan', compact('incomes', 'wallets'));
    }

    public function storeIncome(Request $request): RedirectResponse
    {
        $userId = $this->userId();
        $amount = $this->parseRupiah($request->input('amount'));
        $request->merge(['amount' => $amount]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'source' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'wallet_id' => $this->walletRule(),
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $category = Category::firstOrCreate(
            ['user_id' => $userId, 'name' => $validated['source'], 'type' => 'pemasukan'],
            [
                'icon' => 'wallet',
                'color' => 'emerald',
            ]
        );

        DB::transaction(function () use ($validated, $category, $userId) {
            Transaction::create([
                'user_id' => $userId,
                'type' => 'pemasukan',
                'category_id' => $category->id,
                'wallet_id' => $validated['wallet_id'] ?? null,
                'title' => $validated['title'],
                'amount' => $validated['amount'],
                'transaction_date' => $validated['transaction_date'],
                'note' => $validated['note'] ?? null,
            ]);

            if (!empty($validated['wallet_id'])) {
                $wallet = Wallet::where('user_id', $userId)->find($validated['wallet_id']);
                if ($wallet) {
                    $wallet->increment('balance', $validated['amount']);
                }
            }
        });

        return back()->with('success', 'Pemasukan "' . $validated['title'] . '" berhasil disimpan.');
    }

    public function updateIncome(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureOwned($transaction);
        abort_if($transaction->type !== 'pemasukan', 404);

        $userId = $this->userId();
        $amount = $this->parseRupiah($request->input('amount'));
        $request->merge(['amount' => $amount]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'source' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'wallet_id' => $this->walletRule(),
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $category = Category::firstOrCreate(
            ['user_id' => $userId, 'name' => $validated['source'], 'type' => 'pemasukan'],
            [
                'icon' => 'wallet',
                'color' => 'emerald',
            ]
        );

        DB::transaction(function () use ($validated, $category, $transaction, $userId) {
            if ($transaction->wallet_id) {
                $oldWallet = Wallet::where('user_id', $userId)->find($transaction->wallet_id);
                if ($oldWallet) {
                    $oldWallet->decrement('balance', $transaction->amount);
                }
            }

            $transaction->update([
                'category_id' => $category->id,
                'wallet_id' => $validated['wallet_id'] ?? null,
                'title' => $validated['title'],
                'amount' => $validated['amount'],
                'transaction_date' => $validated['transaction_date'],
                'note' => $validated['note'] ?? null,
            ]);

            if (!empty($validated['wallet_id'])) {
                $newWallet = Wallet::where('user_id', $userId)->find($validated['wallet_id']);
                if ($newWallet) {
                    $newWallet->increment('balance', $validated['amount']);
                }
            }
        });

        return back()->with('success', 'Pemasukan "' . $validated['title'] . '" berhasil diperbarui.');
    }

    public function destroyIncome(Transaction $transaction): RedirectResponse
    {
        $this->ensureOwned($transaction);
        abort_if($transaction->type !== 'pemasukan', 404);

        $userId = $this->userId();

        DB::transaction(function () use ($transaction, $userId) {
            if ($transaction->wallet_id) {
                $wallet = Wallet::where('user_id', $userId)->find($transaction->wallet_id);
                if ($wallet) {
                    $wallet->decrement('balance', $transaction->amount);
                }
            }
            $transaction->delete();
        });

        return back()->with('success', 'Pemasukan berhasil dihapus.');
    }

    public function transaksi(Request $request): View
    {
        $userId = $this->userId();
        UserStarterDataService::ensureForUser($userId);

        $query = Transaction::with(['category', 'wallet'])
            ->where('user_id', $userId)
            ->where('type', 'pengeluaran');

        if ($request->filled('category_id') && $request->category_id !== 'all') {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('note', 'like', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'date-desc');
        match ($sort) {
            'date-asc' => $query->orderBy('transaction_date')->orderBy('id'),
            'amount-desc' => $query->orderByDesc('amount'),
            'amount-asc' => $query->orderBy('amount'),
            default => $query->orderByDesc('transaction_date')->orderByDesc('id'),
        };

        $transactions = $query->get();
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        $wallets = Wallet::where('user_id', $userId)->orderBy('name')->get();

        return view('pages.transaksi', compact('transactions', 'categories', 'wallets'));
    }

    public function quickStoreCategory(Request $request): JsonResponse|RedirectResponse
    {
        $userId = $this->userId();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:pemasukan,pengeluaran'],
        ]);

        $category = Category::firstOrCreate(
            ['user_id' => $userId, 'name' => trim($validated['name']), 'type' => $validated['type']],
            [
                'icon' => 'tag',
                'color' => 'emerald',
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $category->id,
                'name' => $category->name,
                'type' => $category->type,
            ], 201);
        }

        return back()->with('success', 'Kategori "' . $category->name . '" berhasil ditambahkan.');
    }

    public function storeTransaction(Request $request): RedirectResponse
    {
        $userId = $this->userId();
        $amount = $this->parseRupiah($request->input('amount'));

        $request->merge(['amount' => $amount]);
        $validated = $request->validate([
            'type' => ['required', 'in:pemasukan,pengeluaran'],
            'amount' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'category_id' => $this->categoryRule(),
            'wallet_id' => $this->walletRule(),
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $userId) {
            Transaction::create([
                'user_id' => $userId,
                'type' => $validated['type'],
                'amount' => $validated['amount'],
                'title' => $validated['title'],
                'category_id' => $validated['category_id'] ?? null,
                'wallet_id' => $validated['wallet_id'] ?? null,
                'transaction_date' => $validated['transaction_date'],
                'note' => $validated['note'] ?? null,
            ]);

            if (!empty($validated['wallet_id'])) {
                $wallet = Wallet::where('user_id', $userId)->find($validated['wallet_id']);
                if ($wallet) {
                    $delta = $validated['type'] === 'pemasukan' ? $validated['amount'] : -$validated['amount'];
                    $wallet->increment('balance', $delta);
                }
            }
        });

        return back()->with('success', 'Transaksi "' . $validated['title'] . '" berhasil disimpan.');
    }

    public function updateTransaction(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureOwned($transaction);

        $userId = $this->userId();
        $amount = $this->parseRupiah($request->input('amount'));
        $request->merge(['amount' => $amount]);

        $validated = $request->validate([
            'type' => ['required', 'in:pemasukan,pengeluaran'],
            'amount' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'category_id' => $this->categoryRule(),
            'wallet_id' => $this->walletRule(),
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $transaction, $userId) {
            if ($transaction->wallet_id) {
                $oldWallet = Wallet::where('user_id', $userId)->find($transaction->wallet_id);
                if ($oldWallet) {
                    $oldDelta = $transaction->type === 'pemasukan' ? -$transaction->amount : $transaction->amount;
                    $oldWallet->increment('balance', $oldDelta);
                }
            }

            $transaction->update($validated);

            if (!empty($validated['wallet_id'])) {
                $newWallet = Wallet::where('user_id', $userId)->find($validated['wallet_id']);
                if ($newWallet) {
                    $newDelta = $validated['type'] === 'pemasukan' ? $validated['amount'] : -$validated['amount'];
                    $newWallet->increment('balance', $newDelta);
                }
            }
        });

        return back()->with('success', 'Transaksi "' . $validated['title'] . '" berhasil diperbarui.');
    }

    public function destroyTransaction(Transaction $transaction): RedirectResponse
    {
        $this->ensureOwned($transaction);

        $userId = $this->userId();

        DB::transaction(function () use ($transaction, $userId) {
            if ($transaction->wallet_id) {
                $wallet = Wallet::where('user_id', $userId)->find($transaction->wallet_id);
                if ($wallet) {
                    $revert = $transaction->type === 'pemasukan' ? -$transaction->amount : $transaction->amount;
                    $wallet->increment('balance', $revert);
                }
            }
            $transaction->delete();
        });

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    public function kategori(Request $request): View
    {
        $userId = $this->userId();
        UserStarterDataService::ensureForUser($userId);

        $period = $request->get('period', 'bulan');
        if (!in_array($period, ['hari', 'minggu', 'bulan', 'tahun'], true)) {
            $period = 'bulan';
        }

        $selectedCategoryRaw = $request->get('category_id', 'all');
        $selectedCategoryId = ($selectedCategoryRaw !== null && $selectedCategoryRaw !== '' && $selectedCategoryRaw !== 'all')
            ? (int) $selectedCategoryRaw
            : null;

        $now = Carbon::now();
        [$startDate, $endDate, $periodLabel] = match ($period) {
            'hari' => [
                $now->copy()->startOfDay(),
                $now->copy()->endOfDay(),
                '1 Hari (' . $now->format('d M Y') . ')',
            ],
            'minggu' => [
                $now->copy()->startOfWeek(),
                $now->copy()->endOfWeek(),
                'Minggu Ini (' . $now->copy()->startOfWeek()->format('d M') . ' - ' . $now->copy()->endOfWeek()->format('d M Y') . ')',
            ],
            'tahun' => [
                $now->copy()->startOfYear(),
                $now->copy()->endOfYear(),
                'Tahun ' . $now->format('Y'),
            ],
            default => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
                'Bulan ' . $now->format('M Y'),
            ],
        };

        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        $transactions = Transaction::with(['category', 'wallet'])
            ->where('user_id', $userId)
            ->where('type', 'pengeluaran')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $expenseTx = $transactions->filter(function ($tx) use ($startDate, $endDate) {
            $dt = $this->parseTxDate($tx);

            return $dt !== null && $dt->betweenIncluded($startDate, $endDate);
        })->values();

        $totalPengeluaranPeriode = (int) $expenseTx->sum('amount');

        $catMaster = $categories->keyBy('id');
        $rows = $expenseTx
            ->groupBy(fn ($tx) => (int) ($tx->category_id ?? 0))
            ->map(function ($items, $catId) use ($catMaster, $totalPengeluaranPeriode) {
                $cat = $catMaster->get((int) $catId);
                $amount = (int) $items->sum('amount');
                $count = $items->count();
                $pct = $totalPengeluaranPeriode > 0 ? round(($amount / $totalPengeluaranPeriode) * 100, 1) : 0;

                return [
                    'id' => (int) $catId,
                    'name' => $cat?->name ?? 'Tanpa Kategori',
                    'icon' => $cat?->icon ?: 'tag',
                    'description' => $cat?->description ?? '',
                    'amount' => $amount,
                    'count' => $count,
                    'pct' => $pct,
                ];
            })
            ->sortByDesc('amount')
            ->values();

        if ($selectedCategoryId !== null && !$rows->contains('id', $selectedCategoryId)) {
            $masterCat = $catMaster->get($selectedCategoryId);
            if ($masterCat) {
                $rows->push([
                    'id' => (int) $masterCat->id,
                    'name' => $masterCat->name,
                    'icon' => $masterCat->icon ?: 'tag',
                    'description' => $masterCat->description ?? '',
                    'amount' => 0,
                    'count' => 0,
                    'pct' => 0,
                ]);
            }
        }

        $visibleRows = $selectedCategoryId !== null
            ? $rows->where('id', $selectedCategoryId)->values()
            : $rows;

        $selectedCategoryMeta = $selectedCategoryId !== null
            ? ($rows->firstWhere('id', $selectedCategoryId) ?? [
                'id' => $selectedCategoryId,
                'name' => $catMaster->get($selectedCategoryId)?->name ?? 'Kategori Terpilih',
                'icon' => $catMaster->get($selectedCategoryId)?->icon ?: 'tag',
                'description' => $catMaster->get($selectedCategoryId)?->description ?? '',
                'amount' => 0,
                'count' => 0,
                'pct' => 0,
            ])
            : null;

        $filteredDetailTx = $selectedCategoryId !== null
            ? $expenseTx->filter(fn ($tx) => (int) ($tx->category_id ?? 0) === $selectedCategoryId)
                ->sortByDesc(fn ($tx) => ($this->parseTxDate($tx)?->timestamp ?? 0) * 1000000 + (int) ($tx->id ?? 0))
                ->values()
            : collect();

        $selectedCategoryAmount = (int) $filteredDetailTx->sum('amount');
        $selectedCategoryCount = $filteredDetailTx->count();
        $selectedCategoryAvg = $selectedCategoryCount > 0 ? (int) round($selectedCategoryAmount / $selectedCategoryCount) : 0;
        $selectedCategoryShare = $totalPengeluaranPeriode > 0 ? round(($selectedCategoryAmount / $totalPengeluaranPeriode) * 100, 1) : 0;

        $topCategory = $rows->where('amount', '>', 0)->first() ?? $rows->first();

        $filterOptions = $categories->where('type', 'pengeluaran')->sortBy('name')->values();
        if ($filterOptions->isEmpty()) {
            $filterOptions = $categories->sortBy('name')->values();
        }

        return view('pages.kategori', compact(
            'categories',
            'transactions',
            'period',
            'selectedCategoryId',
            'periodLabel',
            'expenseTx',
            'totalPengeluaranPeriode',
            'rows',
            'visibleRows',
            'selectedCategoryMeta',
            'filteredDetailTx',
            'selectedCategoryAmount',
            'selectedCategoryCount',
            'selectedCategoryAvg',
            'selectedCategoryShare',
            'topCategory',
            'filterOptions'
        ));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:pemasukan,pengeluaran'],
            'name' => ['required', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:60'],
            'color' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Category::create([
            'user_id' => $this->userId(),
            'type' => $validated['type'],
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?? 'tag',
            'color' => $validated['color'] ?? 'emerald',
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Kategori "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $this->ensureOwned($category);

        $validated = $request->validate([
            'type' => ['required', 'in:pemasukan,pengeluaran'],
            'name' => ['required', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:60'],
            'color' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update($validated);

        return back()->with('success', 'Kategori "' . $validated['name'] . '" berhasil diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $this->ensureOwned($category);

        $name = $category->name;
        $category->delete();

        return back()->with('success', 'Kategori "' . $name . '" telah dihapus.');
    }

    public function tabungan(): View
    {
        $userId = $this->userId();
        UserStarterDataService::ensureForUser($userId);

        $goals = SavingsGoal::where('user_id', $userId)->orderByDesc('id')->get();
        $wallets = Wallet::where('user_id', $userId)->orderBy('name')->get();

        return view('pages.tabungan', compact('goals', 'wallets'));
    }

    public function storeGoal(Request $request): RedirectResponse
    {
        $savedAmount = $this->parseRupiah($request->input('saved_amount'));
        $targetAmount = $this->parseRupiah($request->input('target_amount'));

        $request->merge([
            'saved_amount' => $savedAmount,
            'target_amount' => $targetAmount,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'saved_amount' => ['required', 'integer', 'min:0'],
            'target_amount' => ['nullable', 'integer', 'min:0'],
            'deadline' => ['nullable', 'date'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);

        SavingsGoal::create([
            'user_id' => $this->userId(),
            'name' => $validated['name'],
            'target_amount' => $validated['target_amount'] ?? 0,
            'saved_amount' => $validated['saved_amount'],
            'deadline' => $validated['deadline'] ?? null,
            'icon' => $validated['icon'] ?? 'piggy-bank',
        ]);

        return back()->with('success', 'Tabungan "' . $validated['name'] . '" berhasil disimpan.');
    }

    public function updateGoal(Request $request, SavingsGoal $goal): RedirectResponse
    {
        $this->ensureOwned($goal);

        $savedAmount = $this->parseRupiah($request->input('saved_amount'));
        $request->merge([
            'saved_amount' => $savedAmount,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'saved_amount' => ['required', 'integer', 'min:0'],
            'deadline' => ['nullable', 'date'],
        ]);

        $goal->update([
            'name' => $validated['name'],
            'saved_amount' => $validated['saved_amount'],
            'deadline' => $validated['deadline'] ?? null,
        ]);

        return back()->with('success', 'Tabungan "' . $validated['name'] . '" berhasil diperbarui.');
    }

    public function depositGoal(Request $request, SavingsGoal $goal): RedirectResponse
    {
        $this->ensureOwned($goal);

        $userId = $this->userId();
        $amount = $this->parseRupiah($request->input('amount'));
        $request->merge(['amount' => $amount]);

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'wallet_id' => $this->walletRule(),
        ]);

        DB::transaction(function () use ($validated, $goal, $userId) {
            $goal->increment('saved_amount', $validated['amount']);

            if (!empty($validated['wallet_id'])) {
                $wallet = Wallet::where('user_id', $userId)->find($validated['wallet_id']);
                if ($wallet) {
                    $wallet->decrement('balance', $validated['amount']);
                }
            }
        });

        return back()->with('success', 'Setoran Rp ' . number_format($validated['amount'], 0, ',', '.') . ' ke "' . $goal->name . '" berhasil ditambahkan.');
    }

    public function destroyGoal(SavingsGoal $goal): RedirectResponse
    {
        $this->ensureOwned($goal);

        $name = $goal->name;
        $goal->delete();

        return back()->with('success', 'Tabungan "' . $name . '" berhasil dihapus.');
    }

    public function kalender(Request $request): View
    {
        $userId = $this->userId();
        UserStarterDataService::ensureForUser($userId);

        $activeMonth = $this->resolveValidMonth($request->get('month'));
        $month = $activeMonth;

        [$calYear, $calMonth] = array_map('intval', explode('-', $activeMonth));
        $firstOfMonth = Carbon::createFromDate($calYear, $calMonth, 1)->startOfDay();
        $daysInMonth = $firstOfMonth->daysInMonth;
        $startOffset = ($firstOfMonth->dayOfWeek + 6) % 7;

        $prevMonthStr = $firstOfMonth->copy()->subMonthNoOverflow()->format('Y-m');
        $nextMonthStr = $firstOfMonth->copy()->addMonthNoOverflow()->format('Y-m');

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $monthShortNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $monthLabel = ($monthNames[$calMonth] ?? $activeMonth) . ' ' . $calYear;

        $todayStr = now()->format('Y-m-d');
        $selectedDate = str_starts_with($todayStr, $activeMonth . '-')
            ? $todayStr
            : $firstOfMonth->format('Y-m-d');

        $transactions = Transaction::with(['category', 'wallet'])
            ->where('user_id', $userId)
            ->where('transaction_date', 'like', $activeMonth . '%')
            ->orderBy('transaction_date')
            ->get();

        $allTx = Transaction::with('category')
            ->where('user_id', $userId)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get()
            ->map(function ($tx) {
                $dt = $this->parseTxDate($tx) ?? Carbon::now();

                return [
                    'id' => $tx->id,
                    'date' => $dt->format('Y-m-d'),
                    'ym' => $dt->format('Y-m'),
                    'year' => (int) $dt->format('Y'),
                    'title' => $tx->title,
                    'type' => $tx->type,
                    'amount' => (int) $tx->amount,
                    'category' => $tx->category?->name ?? 'Tanpa Kategori',
                    'note' => $tx->note,
                ];
            })
            ->values();

        $wallets = Wallet::where('user_id', $userId)->orderBy('name')->get();

        return view('pages.kalender', compact(
            'month',
            'activeMonth',
            'calYear',
            'calMonth',
            'firstOfMonth',
            'daysInMonth',
            'startOffset',
            'prevMonthStr',
            'nextMonthStr',
            'monthNames',
            'monthShortNames',
            'monthLabel',
            'todayStr',
            'selectedDate',
            'transactions',
            'allTx',
            'wallets'
        ));
    }

    public function hutang(): View
    {
        $userId = $this->userId();
        UserStarterDataService::ensureForUser($userId);

        $debts = Debt::where('user_id', $userId)
            ->orderBy('is_paid')
            ->orderBy('due_date')
            ->get();

        return view('pages.hutang', compact('debts'));
    }

    public function storeDebt(Request $request): RedirectResponse
    {
        $amount = $this->parseRupiah($request->input('amount'));
        $request->merge(['amount' => $amount]);

        $validated = $request->validate([
            'type' => ['required', 'in:hutang,piutang'],
            'person_or_label' => ['required', 'string', 'max:200'],
            'amount' => ['required', 'integer', 'min:1'],
            'due_date' => ['nullable', 'date'],
        ]);

        Debt::create([
            'user_id' => $this->userId(),
            'type' => $validated['type'],
            'person_or_label' => $validated['person_or_label'],
            'amount' => $validated['amount'],
            'due_date' => $validated['due_date'] ?? null,
            'is_paid' => false,
        ]);

        return back()->with('success', 'Catatan ' . $validated['type'] . ' berhasil disimpan.');
    }

    public function updateDebt(Request $request, Debt $debt): RedirectResponse
    {
        $this->ensureOwned($debt);

        $amount = $this->parseRupiah($request->input('amount'));
        $request->merge(['amount' => $amount]);

        $validated = $request->validate([
            'type' => ['required', 'in:hutang,piutang'],
            'person_or_label' => ['required', 'string', 'max:200'],
            'amount' => ['required', 'integer', 'min:1'],
            'due_date' => ['nullable', 'date'],
        ]);

        $debt->update([
            'type' => $validated['type'],
            'person_or_label' => $validated['person_or_label'],
            'amount' => $validated['amount'],
            'due_date' => $validated['due_date'] ?? null,
        ]);

        return back()->with('success', 'Catatan ' . $validated['type'] . ' "' . $validated['person_or_label'] . '" berhasil diperbarui.');
    }

    public function destroyDebt(Debt $debt): RedirectResponse
    {
        $this->ensureOwned($debt);

        $label = $debt->person_or_label;
        $debt->delete();

        return back()->with('success', 'Catatan "' . $label . '" berhasil dihapus.');
    }

    public function toggleDebtPaid(Debt $debt): RedirectResponse
    {
        $this->ensureOwned($debt);

        $debt->update(['is_paid' => !$debt->is_paid]);

        return back()->with('success', 'Status "' . $debt->person_or_label . '" berhasil diperbarui.');
    }

    public function laporan(Request $request): View
    {
        $userId = $this->userId();
        UserStarterDataService::ensureForUser($userId);

        $ymExpr = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', transaction_date)"
            : "DATE_FORMAT(transaction_date, '%Y-%m')";

        $monthlySummary = Transaction::select(
                DB::raw("{$ymExpr} as ym"),
                DB::raw("SUM(CASE WHEN type = 'pemasukan' THEN amount ELSE 0 END) as income"),
                DB::raw("SUM(CASE WHEN type = 'pengeluaran' THEN amount ELSE 0 END) as expense")
            )
            ->where('user_id', $userId)
            ->groupBy('ym')
            ->orderByDesc('ym')
            ->get();

        $groupBy = $request->get('group', 'monthly');
        if (!in_array($groupBy, ['monthly', 'weekly', 'yearly'], true)) {
            $groupBy = 'monthly';
        }

        $period = $request->get('period', 'all');
        if (!in_array($period, ['all', '6m', 'q4'], true)) {
            $period = 'all';
        }

        $allTx = Transaction::where('user_id', $userId)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $monthNames = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        $now = Carbon::now();
        $allowedMonths = null;

        if ($period === '6m') {
            $allowedMonths = collect(range(0, 5))
                ->map(fn ($i) => $now->copy()->subMonthsNoOverflow($i)->format('Y-m'))
                ->all();
        } elseif ($period === 'q4') {
            $q4Year = $now->format('Y');
            $allowedMonths = ["{$q4Year}-10", "{$q4Year}-11", "{$q4Year}-12"];
        }

        $filteredTx = $allTx->filter(function ($tx) use ($allowedMonths) {
            if ($allowedMonths === null) {
                return true;
            }
            $dt = $this->parseTxDate($tx);

            return $dt !== null && in_array($dt->format('Y-m'), $allowedMonths, true);
        });

        $monthlyRows = $filteredTx
            ->groupBy(fn ($tx) => ($this->parseTxDate($tx) ?? Carbon::now())->format('Y-m'))
            ->sortKeysDesc()
            ->map(function ($items, $ym) use ($monthNames) {
                [$y, $m] = explode('-', $ym);
                $label = ($monthNames[$m] ?? $m) . ' ' . $y;
                $income = (int) $items->where('type', 'pemasukan')->sum('amount');
                $expense = (int) $items->where('type', 'pengeluaran')->sum('amount');

                return [
                    'key' => $ym,
                    'label' => $label,
                    'sublabel' => $items->count() . ' transaksi',
                    'income' => $income,
                    'expense' => $expense,
                    'diff' => $income - $expense,
                ];
            })
            ->values();

        $weeklyRows = $filteredTx
            ->groupBy(fn ($tx) => ($this->parseTxDate($tx) ?? Carbon::now())->copy()->startOfWeek(CarbonInterface::MONDAY)->format('Y-m-d'))
            ->sortKeysDesc()
            ->map(function ($items, $startDateStr) {
                $start = Carbon::parse($startDateStr);
                $end = $start->copy()->endOfWeek(CarbonInterface::SUNDAY);
                $income = (int) $items->where('type', 'pemasukan')->sum('amount');
                $expense = (int) $items->where('type', 'pengeluaran')->sum('amount');

                return [
                    'key' => $startDateStr,
                    'label' => 'Minggu ' . $start->format('d M') . ' – ' . $end->format('d M Y'),
                    'sublabel' => 'Minggu ke-' . $start->isoWeek() . ' (' . $items->count() . ' tx)',
                    'income' => $income,
                    'expense' => $expense,
                    'diff' => $income - $expense,
                ];
            })
            ->values();

        $yearlyRows = $filteredTx
            ->groupBy(fn ($tx) => ($this->parseTxDate($tx) ?? Carbon::now())->format('Y'))
            ->sortKeysDesc()
            ->map(function ($items, $year) {
                $income = (int) $items->where('type', 'pemasukan')->sum('amount');
                $expense = (int) $items->where('type', 'pengeluaran')->sum('amount');

                return [
                    'key' => $year,
                    'label' => 'Tahun ' . $year,
                    'sublabel' => $items->count() . ' transaksi',
                    'income' => $income,
                    'expense' => $expense,
                    'diff' => $income - $expense,
                ];
            })
            ->values();

        $activeRows = match ($groupBy) {
            'weekly' => $weeklyRows,
            'yearly' => $yearlyRows,
            default => $monthlyRows,
        };

        $groupMeta = match ($groupBy) {
            'weekly' => ['title' => 'Rekapitulasi Mingguan', 'col' => 'Rentang Minggu', 'unit' => 'minggu'],
            'yearly' => ['title' => 'Rekapitulasi Tahunan', 'col' => 'Tahun', 'unit' => 'tahun'],
            default => ['title' => 'Rekapitulasi Bulanan', 'col' => 'Bulan', 'unit' => 'bulan'],
        };

        $totalIncome = (int) $filteredTx->where('type', 'pemasukan')->sum('amount');
        $totalExpense = (int) $filteredTx->where('type', 'pengeluaran')->sum('amount');
        $netSavings = $totalIncome - $totalExpense;
        $savingsRate = $totalIncome > 0 ? round(($netSavings / $totalIncome) * 100, 1) : 0;

        return view('pages.laporan', compact(
            'monthlySummary',
            'groupBy',
            'period',
            'filteredTx',
            'monthlyRows',
            'weeklyRows',
            'yearlyRows',
            'activeRows',
            'groupMeta',
            'totalIncome',
            'totalExpense',
            'netSavings',
            'savingsRate'
        ));
    }

    public function pengaturan(): View
    {
        return view('pages.pengaturan');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($request->user()?->id)],
        ]);

        if ($user = $request->user()) {
            $user->update([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
            ]);
        }

        return back()->with('success', 'Preferensi profil "' . $validated['name'] . '" berhasil disimpan.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if ($user = $request->user()) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
