<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use App\Models\FinancialGoal;
use App\Models\GoalContribution;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class FinancialGoalTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Wallet $wallet;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->wallet = Wallet::create([
            'user_id' => $this->user->id,
            'name' => 'Rekening Tabungan',
            'current_balance' => 5000000, // 5 juta
        ]);
    }

    public function test_user_can_create_financial_goal(): void
    {
        $response = $this->actingAs($this->user)->post(route('financial_goals.store'), [
            'name' => 'Beli Laptop',
            'type' => 'laptop',
            'target_amount' => 10000000,
            'priority' => 'high',
            'deadline' => Carbon::now()->addYear()->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('financial_goals.index'));
        $this->assertDatabaseHas('financial_goals', [
            'name' => 'Beli Laptop',
            'target_amount' => 10000000,
            'current_amount' => 0,
            'status' => 'active'
        ]);
    }

    public function test_goal_contribution_deducts_wallet_balance(): void
    {
        $goal = FinancialGoal::create([
            'user_id' => $this->user->id,
            'name' => 'Beli Laptop',
            'type' => 'laptop',
            'target_amount' => 10000000,
            'current_amount' => 0,
            'priority' => 'high',
            'deadline' => Carbon::now()->addYear(),
            'status' => 'active'
        ]);

        // Contribute 2 million
        $response = $this->actingAs($this->user)->post(route('goal_contributions.store'), [
            'financial_goal_id' => $goal->id,
            'wallet_id' => $this->wallet->id,
            'amount' => 2000000,
            'contribution_date' => date('Y-m-d'),
            'note' => 'Cicilan pertama'
        ]);

        $response->assertSessionHas('success');
        
        // Assert Goal Amount Updated
        $this->assertDatabaseHas('financial_goals', [
            'id' => $goal->id,
            'current_amount' => 2000000
        ]);

        // Assert Wallet Deducted via EDA (5000000 - 2000000 = 3000000)
        $this->assertDatabaseHas('wallets', [
            'id' => $this->wallet->id,
            'current_balance' => 3000000
        ]);
    }

    public function test_goal_auto_completes_when_target_reached(): void
    {
        $goal = FinancialGoal::create([
            'user_id' => $this->user->id,
            'name' => 'Beli Laptop',
            'type' => 'laptop',
            'target_amount' => 10000000,
            'current_amount' => 8000000,
            'priority' => 'high',
            'deadline' => Carbon::now()->addYear(),
            'status' => 'active'
        ]);
        
        GoalContribution::create([
            'financial_goal_id' => $goal->id,
            'wallet_id' => $this->wallet->id,
            'amount' => 8000000,
            'contribution_date' => date('Y-m-d')
        ]);

        // Contribute remaining 2 million
        $this->actingAs($this->user)->post(route('goal_contributions.store'), [
            'financial_goal_id' => $goal->id,
            'wallet_id' => $this->wallet->id,
            'amount' => 2000000,
            'contribution_date' => date('Y-m-d')
        ]);

        $this->assertDatabaseHas('financial_goals', [
            'id' => $goal->id,
            'current_amount' => 10000000,
            'status' => 'completed'
        ]);
    }

    public function test_goal_contribution_fails_if_wallet_balance_insufficient(): void
    {
        $goal = FinancialGoal::create([
            'user_id' => $this->user->id,
            'name' => 'Beli Laptop',
            'type' => 'laptop',
            'target_amount' => 10000000,
            'current_amount' => 0,
            'priority' => 'high',
            'deadline' => Carbon::now()->addYear(),
            'status' => 'active'
        ]);

        // Wallet only has 5 million, trying to contribute 6 million
        $response = $this->actingAs($this->user)->post(route('goal_contributions.store'), [
            'financial_goal_id' => $goal->id,
            'wallet_id' => $this->wallet->id,
            'amount' => 6000000,
            'contribution_date' => date('Y-m-d'),
        ]);

        $response->assertSessionHas('error');
        
        // Assert Goal Amount NOT Updated
        $this->assertDatabaseHas('financial_goals', [
            'id' => $goal->id,
            'current_amount' => 0
        ]);
    }
}
