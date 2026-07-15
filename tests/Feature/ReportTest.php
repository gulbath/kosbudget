<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use App\Models\Income;
use App\Models\Expense;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_export_csv_report()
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

        $response = $this->actingAs($user)->post(route('reports.export'), [
            'start_date' => date('Y-m-01'),
            'end_date' => date('Y-m-t'),
            'format' => 'csv'
        ]);

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Salary', $response->getContent());
    }

    public function test_user_can_export_pdf_report()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post(route('reports.export'), [
            'start_date' => date('Y-m-01'),
            'end_date' => date('Y-m-t'),
            'format' => 'pdf'
        ]);

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }
}
