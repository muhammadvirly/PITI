<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class UserStarterDataService
{
    /**
     * Default categories created once for a new user or a user with no categories.
     *
     * @var array<int, array{type: string, name: string, icon: string, color: string}>
     */
    private const DEFAULT_CATEGORIES = [
        ['type' => 'pengeluaran', 'name' => 'Makan & Minum', 'icon' => 'utensils', 'color' => 'emerald'],
        ['type' => 'pengeluaran', 'name' => 'Transportasi', 'icon' => 'car', 'color' => 'sky'],
        ['type' => 'pengeluaran', 'name' => 'Belanja', 'icon' => 'shopping-bag', 'color' => 'amber'],
        ['type' => 'pengeluaran', 'name' => 'Tagihan & Listrik', 'icon' => 'zap', 'color' => 'slate'],
        ['type' => 'pengeluaran', 'name' => 'Kesehatan', 'icon' => 'heart-pulse', 'color' => 'emerald'],
        ['type' => 'pengeluaran', 'name' => 'Hiburan', 'icon' => 'film', 'color' => 'sky'],
        ['type' => 'pemasukan', 'name' => 'Gaji', 'icon' => 'briefcase', 'color' => 'emerald'],
        ['type' => 'pemasukan', 'name' => 'Bonus / Freelance', 'icon' => 'laptop', 'color' => 'sky'],
    ];

    /**
     * Ensure a user has starter wallet and categories without creating duplicates.
     */
    public static function ensureForUser(int $userId): void
    {
        if ($userId <= 0) {
            return;
        }

        $needsWallet = Wallet::where('user_id', $userId)->doesntExist();
        $needsCategories = Category::where('user_id', $userId)->doesntExist();

        if (!$needsWallet && !$needsCategories) {
            return;
        }

        DB::transaction(function () use ($userId, $needsWallet, $needsCategories) {
            if ($needsWallet) {
                Wallet::firstOrCreate(
                    ['user_id' => $userId, 'name' => 'Dompet Utama'],
                    ['balance' => 0]
                );
            }

            if ($needsCategories) {
                foreach (self::DEFAULT_CATEGORIES as $item) {
                    Category::firstOrCreate(
                        [
                            'user_id' => $userId,
                            'name' => $item['name'],
                            'type' => $item['type'],
                        ],
                        [
                            'icon' => $item['icon'],
                            'color' => $item['color'],
                        ]
                    );
                }
            }
        });
    }
}
