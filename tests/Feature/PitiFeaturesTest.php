<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Debt;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PitiFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_pages_and_guest_redirects(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('ringkasan'))->assertRedirect(route('login'));

        $loginRes = $this->get(route('login'));
        $loginRes->assertOk()
            ->assertSee('name="remember"', false)
            ->assertSee('togglePassword(', false)
            ->assertSee('toggleTheme()', false);

        $registerRes = $this->get(route('register'));
        $registerRes->assertOk()
            ->assertSee('togglePassword(', false)
            ->assertSee('toggleTheme()', false);
    }

    public function test_register_login_with_and_without_remember_and_logout(): void
    {
        $regRes = $this->post(route('register.submit'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $regRes->assertRedirect(route('ringkasan'));
        $this->assertAuthenticated();
        $user = User::where('email', 'siti@example.com')->firstOrFail();
        $this->assertSame('Siti Aminah', $user->name);

        // Starter data created on registration without duplicates on subsequent page visits
        $this->assertDatabaseHas('wallets', [
            'user_id' => $user->id,
            'name' => 'Dompet Utama',
            'balance' => 0,
        ]);
        $this->assertSame(8, Category::where('user_id', $user->id)->count());
        $this->get(route('ringkasan'))->assertOk();
        $this->get(route('transaksi'))->assertOk();
        $this->assertSame(1, Wallet::where('user_id', $user->id)->count());
        $this->assertSame(8, Category::where('user_id', $user->id)->count());

        // Logout
        $logoutRes = $this->post(route('logout'));
        $logoutRes->assertRedirect(route('login'));
        $this->assertGuest();

        // Login without remember
        $loginNoRem = $this->post(route('login.submit'), [
            'email' => 'siti@example.com',
            'password' => 'password123',
        ]);
        $loginNoRem->assertRedirect(route('ringkasan'));
        $this->assertAuthenticatedAs($user);
        $user->refresh();
        $this->assertNull($user->remember_token);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        // Login with remember
        $loginWithRem = $this->post(route('login.submit'), [
            'email' => 'siti@example.com',
            'password' => 'password123',
            'remember' => '1',
        ]);
        $loginWithRem->assertRedirect(route('ringkasan'));
        $loginWithRem->assertCookie(Auth::getRecallerName());
        $this->assertAuthenticatedAs($user);
        $user->refresh();
        $this->assertNotNull($user->remember_token);

        // Intended redirect check
        $this->post(route('logout'));
        $this->get(route('tabungan'))->assertRedirect(route('login'));
        $this->post(route('login.submit'), [
            'email' => 'siti@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('tabungan'));
    }

    public function test_ringkasan_dashboard_renders_metrics_and_budgets(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'name' => 'BCA', 'balance' => 1500000]);
        $cat = Category::create(['user_id' => $user->id, 'type' => 'pengeluaran', 'name' => 'Makan', 'icon' => 'utensils', 'color' => 'emerald']);

        Transaction::create([
            'user_id' => $user->id,
            'type' => 'pemasukan',
            'wallet_id' => $wallet->id,
            'title' => 'Gaji',
            'amount' => 5000000,
            'transaction_date' => '2026-12-01',
        ]);
        Transaction::create([
            'user_id' => $user->id,
            'type' => 'pengeluaran',
            'category_id' => $cat->id,
            'wallet_id' => $wallet->id,
            'title' => 'Makan Siang',
            'amount' => 50000,
            'transaction_date' => '2026-12-02',
        ]);
        Budget::create(['user_id' => $user->id, 'category_id' => $cat->id, 'month' => '2026-12', 'limit_amount' => 500000]);
        SavingsGoal::create(['user_id' => $user->id, 'name' => 'Darurat', 'target_amount' => 1000000, 'saved_amount' => 250000]);

        $res = $this->actingAs($user)->get(route('ringkasan', ['month' => '2026-12']));
        $res->assertOk()
            ->assertSee('Dashboard Keuangan')
            ->assertSee('Rp 5.000.000')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 250.000')
            ->assertSee('Makan Siang');
    }

    public function test_transaksi_and_pemasukan_crud_and_wallet_sync(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'name' => 'Mandiri', 'balance' => 1000000]);

        $this->actingAs($user);

        // Quick category
        $quickRes = $this->postJson(route('transaksi.kategori-cepat'), [
            'name' => 'Kopi',
            'type' => 'pengeluaran',
        ]);
        $quickRes->assertCreated()->assertJsonFragment(['name' => 'Kopi', 'type' => 'pengeluaran']);
        $catId = $quickRes->json('id');

        // Store expense
        $this->post(route('transaksi.store'), [
            'type' => 'pengeluaran',
            'amount' => '150.000',
            'title' => 'Ngopi Bareng',
            'category_id' => $catId,
            'wallet_id' => $wallet->id,
            'transaction_date' => '2026-12-03',
        ])->assertRedirect();

        $wallet->refresh();
        $this->assertSame(850000, (int) $wallet->balance);
        $tx = Transaction::where('title', 'Ngopi Bareng')->firstOrFail();

        // Update expense
        $this->put(route('transaksi.update', $tx), [
            'type' => 'pengeluaran',
            'amount' => '200.000',
            'title' => 'Ngopi Updated',
            'category_id' => $catId,
            'wallet_id' => $wallet->id,
            'transaction_date' => '2026-12-03',
        ])->assertRedirect();

        $wallet->refresh();
        $this->assertSame(800000, (int) $wallet->balance);

        // Filter & Sort page
        $this->get(route('transaksi', ['search' => 'Ngopi', 'category_id' => $catId, 'sort' => 'amount-desc']))
            ->assertOk()
            ->assertSee('Ngopi Updated');

        // Delete expense
        $this->delete(route('transaksi.destroy', $tx))->assertRedirect();
        $wallet->refresh();
        $this->assertSame(1000000, (int) $wallet->balance);

        // Store income
        $this->post(route('pemasukan.store'), [
            'title' => 'Gaji Desember',
            'source' => 'Gaji Tetap',
            'amount' => '3.000.000',
            'transaction_date' => '2026-12-01',
            'wallet_id' => $wallet->id,
        ])->assertRedirect();

        $wallet->refresh();
        $this->assertSame(4000000, (int) $wallet->balance);
        $inc = Transaction::where('title', 'Gaji Desember')->firstOrFail();

        // Update income
        $this->put(route('pemasukan.update', $inc), [
            'title' => 'Gaji Desember Revisi',
            'source' => 'Gaji Tetap',
            'amount' => '3.500.000',
            'transaction_date' => '2026-12-01',
            'wallet_id' => $wallet->id,
        ])->assertRedirect();

        $wallet->refresh();
        $this->assertSame(4500000, (int) $wallet->balance);

        $this->get(route('pemasukan'))->assertOk()->assertSee('Gaji Desember Revisi');

        // Delete income
        $this->delete(route('pemasukan.destroy', $inc))->assertRedirect();
        $wallet->refresh();
        $this->assertSame(1000000, (int) $wallet->balance);
    }

    public function test_kategori_crud_and_usage_view(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('kategori.store'), [
            'type' => 'pengeluaran',
            'name' => 'Transportasi Kota',
            'icon' => 'car',
            'color' => 'sky',
        ])->assertRedirect();

        $cat = Category::where('name', 'Transportasi Kota')->firstOrFail();

        $this->put(route('kategori.update', $cat), [
            'type' => 'pengeluaran',
            'name' => 'Transportasi Umum',
            'icon' => 'bus',
            'color' => 'emerald',
        ])->assertRedirect();

        $cat->refresh();
        $this->assertSame('Transportasi Umum', $cat->name);

        Transaction::create([
            'user_id' => $user->id,
            'type' => 'pengeluaran',
            'category_id' => $cat->id,
            'title' => 'Tiket KRL',
            'amount' => 15000,
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        foreach (['hari', 'minggu', 'bulan', 'tahun'] as $period) {
            $this->get(route('kategori', ['period' => $period]))
                ->assertOk()
                ->assertSee('Transportasi Umum');
        }

        $this->delete(route('kategori.destroy', $cat))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_tabungan_crud_zero_saved_and_deposit(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create(['user_id' => $user->id, 'name' => 'Tunai', 'balance' => 500000]);
        $this->actingAs($user);

        $this->post(route('tabungan.store'), [
            'name' => 'Laptop Baru',
            'saved_amount' => '0',
            'target_amount' => '10.000.000',
            'deadline' => '2027-01-01',
        ])->assertRedirect();

        $goal = SavingsGoal::where('name', 'Laptop Baru')->firstOrFail();
        $this->assertSame(0, (int) $goal->saved_amount);
        $this->assertSame(10000000, (int) $goal->target_amount);

        // Deposit
        $this->post(route('tabungan.deposit', $goal), [
            'amount' => '200.000',
            'wallet_id' => $wallet->id,
        ])->assertRedirect();

        $goal->refresh();
        $wallet->refresh();
        $this->assertSame(200000, (int) $goal->saved_amount);
        $this->assertSame(300000, (int) $wallet->balance);

        // Update
        $this->put(route('tabungan.update', $goal), [
            'name' => 'Laptop Kerja',
            'saved_amount' => '250.000',
            'deadline' => '2027-02-01',
        ])->assertRedirect();

        $goal->refresh();
        $this->assertSame('Laptop Kerja', $goal->name);
        $this->assertSame(250000, (int) $goal->saved_amount);

        $this->get(route('tabungan'))->assertOk()->assertSee('Laptop Kerja');

        $this->delete(route('tabungan.destroy', $goal))->assertRedirect();
        $this->assertDatabaseMissing('savings_goals', ['id' => $goal->id]);
    }

    public function test_kalender_and_hutang_features(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Transaction::create([
            'user_id' => $user->id,
            'type' => 'pemasukan',
            'title' => 'Bonus Proyek',
            'amount' => 750000,
            'transaction_date' => '2026-12-04',
        ]);

        $this->get(route('kalender', ['month' => '2026-12']))
            ->assertOk()
            ->assertSee('Bonus Proyek');

        // Hutang CRUD
        $this->post(route('hutang.store'), [
            'type' => 'hutang',
            'person_or_label' => 'Budi Santoso',
            'amount' => '300.000',
            'due_date' => '2026-12-20',
        ])->assertRedirect();

        $debt = Debt::where('person_or_label', 'Budi Santoso')->firstOrFail();
        $this->assertFalse((bool) $debt->is_paid);

        $this->patch(route('hutang.toggle-paid', $debt))->assertRedirect();
        $debt->refresh();
        $this->assertTrue((bool) $debt->is_paid);

        $this->put(route('hutang.update', $debt), [
            'type' => 'piutang',
            'person_or_label' => 'Budi Santoso Revisi',
            'amount' => '350.000',
            'due_date' => '2026-12-25',
        ])->assertRedirect();

        $this->get(route('hutang', ['tab' => 'piutang']))
            ->assertOk()
            ->assertSee('Budi Santoso Revisi');

        $this->delete(route('hutang.destroy', $debt))->assertRedirect();
        $this->assertDatabaseMissing('debts', ['id' => $debt->id]);
    }

    public function test_laporan_keuangan_groups_periods_and_excel_export(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Transaction::create([
            'user_id' => $user->id,
            'type' => 'pemasukan',
            'title' => 'Gaji',
            'amount' => 4000000,
            'transaction_date' => '2026-12-01',
        ]);
        Transaction::create([
            'user_id' => $user->id,
            'type' => 'pengeluaran',
            'title' => 'Listrik',
            'amount' => 300000,
            'transaction_date' => '2026-12-02',
        ]);

        foreach (['monthly', 'weekly', 'yearly'] as $group) {
            foreach (['all', '6m', 'q4'] as $period) {
                $this->get(route('laporan', ['group' => $group, 'period' => $period]))
                    ->assertOk()
                    ->assertSee('exportReportExcel()', false);
            }
        }
    }

    public function test_pengaturan_and_mobile_navigation_burger_menu(): void
    {
        $user = User::factory()->create([
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.com',
        ]);
        $this->actingAs($user);

        // Verify mobile burger menu & user info appear on app layout
        $this->get(route('ringkasan'))
            ->assertOk()
            ->assertSee('id="mobile-menu-toggle"', false)
            ->assertSee('id="mobile-nav-drawer"', false)
            ->assertSee('id="mobile-menu-close"', false)
            ->assertSee('id="confirm-delete-modal"', false)
            ->assertSee('Andi Wijaya')
            ->assertSee('andi@example.com')
            ->assertSee(route('logout'), false);

        // Verify mobile-action buttons remain intact on action pages and no native confirm() is rendered
        $this->get(route('transaksi'))->assertOk()->assertSee('openTxModal()', false)->assertDontSee('return confirm(', false);
        $this->get(route('pemasukan'))->assertOk()->assertSee('openIncomeModal()', false)->assertDontSee('return confirm(', false);
        $this->get(route('tabungan'))->assertOk()->assertSee('openTargetModal()', false)->assertDontSee('return confirm(', false);
        $this->get(route('hutang'))->assertOk()->assertSee('openCreateDebtModal()', false)->assertDontSee('return confirm(', false);
        $this->get(route('laporan'))->assertOk()->assertSee('exportReportExcel()', false);

        // Settings page & profile update
        $this->get(route('pengaturan'))
            ->assertOk()
            ->assertSee('Andi Wijaya')
            ->assertSee('andi@example.com');

        $this->post(route('pengaturan.update'), [
            'name' => 'Andi Pratama',
            'email' => 'andi.baru@example.com',
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('Andi Pratama', $user->name);
        $this->assertSame('andi.baru@example.com', $user->email);
    }

    public function test_multi_user_isolation_and_relation_ownership_validation(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $ownerWallet = Wallet::create(['user_id' => $owner->id, 'name' => 'BCA Owner', 'balance' => 1000000]);
        $ownerCat = Category::create(['user_id' => $owner->id, 'type' => 'pengeluaran', 'name' => 'Rahasia Owner']);
        $ownerGoal = SavingsGoal::create(['user_id' => $owner->id, 'name' => 'Target Owner', 'target_amount' => 5000000, 'saved_amount' => 100000]);
        $ownerDebt = Debt::create(['user_id' => $owner->id, 'type' => 'hutang', 'person_or_label' => 'Hutang Owner', 'amount' => 250000]);
        $ownerTx = Transaction::create([
            'user_id' => $owner->id,
            'type' => 'pengeluaran',
            'category_id' => $ownerCat->id,
            'wallet_id' => $ownerWallet->id,
            'title' => 'Transaksi Owner',
            'amount' => 75000,
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $this->actingAs($other);

        // Starter data automatically initialized for existing user without data
        $this->get(route('ringkasan'))
            ->assertOk()
            ->assertDontSee('Transaksi Owner');
        $this->assertDatabaseHas('wallets', ['user_id' => $other->id, 'name' => 'Dompet Utama', 'balance' => 0]);

        $this->get(route('tabungan'))->assertOk()->assertDontSee('Target Owner');
        $this->get(route('hutang'))->assertOk()->assertDontSee('Hutang Owner');
        $this->get(route('kalender'))->assertOk()->assertDontSee('Transaksi Owner');

        // Cannot attach another user's wallet_id or category_id
        $this->post(route('transaksi.store'), [
            'type' => 'pengeluaran',
            'amount' => '50.000',
            'title' => 'Coba Pakai Relasi Orang',
            'category_id' => $ownerCat->id,
            'wallet_id' => $ownerWallet->id,
            'transaction_date' => now()->format('Y-m-d'),
        ])->assertSessionHasErrors(['category_id', 'wallet_id']);

        $this->post(route('pemasukan.store'), [
            'title' => 'Coba Pakai Wallet Orang',
            'source' => 'Gaji Tetap',
            'amount' => '100.000',
            'transaction_date' => now()->format('Y-m-d'),
            'wallet_id' => $ownerWallet->id,
        ])->assertSessionHasErrors(['wallet_id']);

        $otherGoal = SavingsGoal::create(['user_id' => $other->id, 'name' => 'Target Other', 'target_amount' => 100000, 'saved_amount' => 0]);
        $this->post(route('tabungan.deposit', $otherGoal), [
            'amount' => '10.000',
            'wallet_id' => $ownerWallet->id,
        ])->assertSessionHasErrors(['wallet_id']);

        // Cannot mutate another user's records
        $this->delete(route('transaksi.destroy', $ownerTx))->assertNotFound();
        $this->delete(route('kategori.destroy', $ownerCat))->assertNotFound();
        $this->delete(route('tabungan.destroy', $ownerGoal))->assertNotFound();
        $this->delete(route('hutang.destroy', $ownerDebt))->assertNotFound();

        $ownerWallet->refresh();
        $this->assertSame(1000000, (int) $ownerWallet->balance);
    }

    public function test_change_password_in_pengaturan(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpass123'),
        ]);
        $this->actingAs($user);

        // Wrong current password fails
        $this->post(route('pengaturan.password'), [
            'current_password' => 'wrongpass',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors(['current_password']);

        // Valid current password updates password
        $this->post(route('pengaturan.password'), [
            'current_password' => 'oldpass123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertTrue(Hash::check('newpass123', $user->password));

        // Can log in with new password
        $this->post(route('logout'));
        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'newpass123',
        ])->assertRedirect(route('ringkasan'));
    }
}
