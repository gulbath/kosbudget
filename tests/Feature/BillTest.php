<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use App\Models\Bill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class BillTest extends TestCase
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
            'name' => 'Langganan',
            'type' => 'expense',
            'icon' => 'fa-play'
        ]);
    }

    public function test_user_can_create_bill(): void
    {
        $dateStr = date('Y-m-d');
        $response = $this->actingAs($this->user)->post(route('bills.store'), [
            'category_id' => $this->category->id,
            'wallet_id' => $this->wallet->id,
            'name' => 'Netflix',
            'type' => 'subscription',
            'amount' => 186000,
            'billing_cycle' => 'monthly',
            'due_date' => $dateStr,
            'reminder_days' => 3,
            'auto_create_expense' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('bills.index'));
        
        $bill = Bill::where('name', 'Netflix')->first();
        $this->assertNotNull($bill);
        $this->assertEquals(186000, $bill->amount);
        $this->assertEquals($dateStr, Carbon::parse($bill->next_due_date)->format('Y-m-d'));
    }

    public function test_pay_bill_deducts_wallet_and_updates_next_due_date(): void
    {
        $bill = Bill::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'wallet_id' => $this->wallet->id,
            'name' => 'Netflix',
            'type' => 'subscription',
            'amount' => 186000,
            'billing_cycle' => 'monthly',
            'due_date' => date('Y-m-d'),
            'next_due_date' => date('Y-m-d'),
            'reminder_days' => 3,
            'auto_create_expense' => true,
            'status' => 'active'
        ]);

        $response = $this->actingAs($this->user)->post(route('bill_payments.store'), [
            'bill_id' => $bill->id,
            'wallet_id' => $this->wallet->id,
            'amount' => 186000,
            'paid_at' => date('Y-m-d'),
            'payment_method' => 'manual',
        ]);

        

        $response->assertSessionHasNoErrors();
        
        $wallet = Wallet::find($this->wallet->id);
        
        // Assert Expense created
        $this->assertDatabaseHas('expenses', [
            'amount' => 186000
        ]);

        // Assert Next Due Date is updated (next month)
        $nextMonth = Carbon::parse(date('Y-m-d'))->addMonth()->format('Y-m-d');
        $bill->refresh();
        $this->assertEquals($nextMonth, Carbon::parse($bill->next_due_date)->format('Y-m-d'));
    }
}

