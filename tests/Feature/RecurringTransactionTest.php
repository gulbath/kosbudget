<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use App\Models\RecurringTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class RecurringTransactionTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Wallet $wallet;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->wallet = Wallet::create([
            'user_id' => $this->user->id,
            'name' => 'Rekening Utama',
            'current_balance' => 5000000,
        ]);
        $this->category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Gaji',
            'type' => 'income',
            'icon' => 'fa-money-bill'
        ]);
    }

    public function test_user_can_create_recurring_transaction(): void
    {
        $response = $this->actingAs($this->user)->post(route('recurring_transactions.store'), [
            'title' => 'Gaji Bulanan',
            'type' => 'income',
            'category_id' => $this->category->id,
            'wallet_id' => $this->wallet->id,
            'amount' => 10000000,
            'frequency' => 'monthly',
            'start_date' => date('Y-m-d'),
            'auto_execute' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        
        $log = \App\Models\RecurringTransactionLog::first();
        if ($log && $log->status === 'failed') {
            dd($log->message);
        }
        
        $response->assertRedirect(route('recurring_transactions.index'));
        
        $this->assertDatabaseHas('recurring_transactions', [
            'title' => 'Gaji Bulanan',
            'amount' => 10000000,
            'frequency' => 'monthly'
        ]);
    }

    public function test_execute_now_creates_income_and_adds_wallet(): void
    {
        $transaction = RecurringTransaction::create([
            'user_id' => $this->user->id,
            'wallet_id' => $this->wallet->id,
            'category_id' => $this->category->id,
            'type' => 'income',
            'title' => 'Gaji Bulanan',
            'amount' => 5000000,
            'frequency' => 'monthly',
            'start_date' => date('Y-m-d'),
            'next_run_at' => Carbon::parse(date('Y-m-d'))->startOfDay(),
            'status' => 'active',
            'auto_execute' => true
        ]);

        $response = $this->actingAs($this->user)->post(route('recurring_transactions.execute', $transaction->id));

        $response->assertSessionHasNoErrors();
        
        // Cek log
                $this->assertDatabaseHas('recurring_transaction_logs', [
            'recurring_transaction_id' => $transaction->id,
            'status' => 'success'
        ]);

        // Cek Income Terbuat
        $this->assertDatabaseHas('incomes', [
            'amount' => 5000000
        ]);

        // Cek Saldo Bertambah
        $this->assertDatabaseHas('wallets', [
            'id' => $this->wallet->id,
            'current_balance' => 10000000 // 5jt awal + 5jt gaji
        ]);

        // Cek next_run_at maju ke bulan depan
        $transaction->refresh();
        $nextMonth = Carbon::parse(date('Y-m-d'))->addMonth()->startOfDay();
        $this->assertEquals($nextMonth->format('Y-m-d H:i:s'), $transaction->next_run_at->format('Y-m-d H:i:s'));
        $this->assertEquals(1, $transaction->executed_count);
    }
}





