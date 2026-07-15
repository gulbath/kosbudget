<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use App\Models\Expense;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Wallet $wallet;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->wallet = Wallet::create(['user_id' => $this->user->id, 'name' => 'Cash', 'current_balance' => 1000000]);
        $this->category = Category::create(['user_id' => $this->user->id, 'name' => 'Food', 'type' => 'expense', 'icon' => 'fa-utensils', 'color' => '#000000']);
    }

    public function test_user_can_create_expense_with_sufficient_balance(): void
    {
        $response = $this->actingAs($this->user)->post(route('expenses.store'), [
            'wallet_id' => $this->wallet->id,
            'category_id' => $this->category->id,
            'amount' => 100000,
            'transaction_date' => '2023-10-10',
            'payment_method' => 'cash',
        ]);

        $response->assertRedirect(route('expenses.index'));
        $this->assertDatabaseHas('expenses', ['amount' => 100000]);
        
        // Cek apakah saldo wallet berkurang (karena ada listener UpdateWalletBalanceListener)
        $this->assertEquals(900000, $this->wallet->fresh()->current_balance);
    }
    
    public function test_user_cannot_create_expense_with_insufficient_balance(): void
    {
        $response = $this->actingAs($this->user)->post(route('expenses.store'), [
            'wallet_id' => $this->wallet->id,
            'category_id' => $this->category->id,
            'amount' => 1500000, // melebihi saldo 1jt
            'transaction_date' => '2023-10-10',
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHas('error'); // Exception thrown and caught in controller
        $this->assertDatabaseMissing('expenses', ['amount' => 1500000]);
        
        // Saldo utuh
        $this->assertEquals(1000000, $this->wallet->fresh()->current_balance);
    }
}
