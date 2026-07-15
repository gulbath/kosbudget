<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use App\Models\Income;
use App\Models\Expense;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_dashboard()
    {
        $user = User::factory()->create();
        
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Main Wallet',
                                    'current_balance' => 1000000
        ]);

        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Salary',
            'type' => 'income'
        ]);

        Income::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 5000000,
            'transaction_date' => date('Y-m-d'),
            'payment_method' => 'cash'
        ]);

        Expense::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'category_id' => Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense'])->id,
            'amount' => 1000000,
            'transaction_date' => date('Y-m-d'),
            'payment_method' => 'cash'
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Smart Dashboard');
        $response->assertSee('Total Saldo');
        $response->assertSee('Pemasukan (Bulan Ini)');
        $response->assertSee('Pengeluaran (Bulan Ini)');
    }

    public function test_guest_cannot_view_dashboard()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect('/login');
    }
}

