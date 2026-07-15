<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\FinancialPlan;
use App\Models\BudgetAllocation;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialPlanTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Makan',
            'type' => 'expense',
            'icon' => 'fa-utensils',
            'color' => '#000'
        ]);
    }

    public function test_user_can_create_financial_plan_with_zero_based_budget(): void
    {
        $response = $this->actingAs($this->user)->post(route('financial_plans.store'), [
            'name' => 'Anggaran Januari',
            'month' => 1,
            'year' => 2024,
            'total_income' => 5000000,
            'allocations' => [
                [
                    'category_id' => $this->category->id,
                    'allocated_amount' => 2000000,
                    'warning_percentage' => 80
                ]
            ]
        ]);

        $response->assertRedirect(route('financial_plans.index'));
        $this->assertDatabaseHas('financial_plans', [
            'total_income' => 5000000,
            'total_budget' => 2000000,
            'remaining_budget' => 3000000
        ]);
        $this->assertDatabaseHas('budget_allocations', [
            'allocated_amount' => 2000000,
            'category_id' => $this->category->id
        ]);
    }
    
    public function test_zero_based_budget_validation_fails_when_exceeded(): void
    {
        $response = $this->actingAs($this->user)->post(route('financial_plans.store'), [
            'name' => 'Anggaran Januari',
            'month' => 1,
            'year' => 2024,
            'total_income' => 1000000,
            'allocations' => [
                [
                    'category_id' => $this->category->id,
                    'allocated_amount' => 2000000, // Exceeds income
                    'warning_percentage' => 80
                ]
            ]
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('financial_plans', ['total_income' => 1000000]);
    }
    
    public function test_expense_creation_updates_budget_allocation_and_health(): void
    {
        // Setup Wallet & Plan
        $wallet = Wallet::create(['user_id' => $this->user->id, 'name' => 'Cash', 'current_balance' => 5000000]);
        
        $plan = FinancialPlan::create([
            'user_id' => $this->user->id,
            'name' => 'Anggaran',
            'month' => 1,
            'year' => 2024,
            'total_income' => 5000000,
            'total_budget' => 2000000,
            'remaining_budget' => 3000000,
            'budget_health' => 100,
            'status' => 'active'
        ]);
        
        BudgetAllocation::create([
            'financial_plan_id' => $plan->id,
            'category_id' => $this->category->id,
            'allocated_amount' => 2000000,
            'used_amount' => 0,
            'remaining_amount' => 2000000,
            'warning_percentage' => 80,
            'status' => 'normal'
        ]);
        
        // Create Expense triggering listener
        $this->actingAs($this->user)->post(route('expenses.store'), [
            'wallet_id' => $wallet->id,
            'category_id' => $this->category->id,
            'amount' => 1600000, // 80% of 2jt, should trigger warning
            'transaction_date' => '2024-01-15',
            'payment_method' => 'cash',
        ]);
        
        $this->assertDatabaseHas('budget_allocations', [
            'used_amount' => 1600000,
            'status' => 'warning' // Must be changed to warning
        ]);
        
        $this->assertDatabaseHas('financial_plans', [
            'budget_health' => 20 // 100 - (1600000/2000000*100)
        ]);
    }
}
