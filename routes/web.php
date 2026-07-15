<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.destroy');
    
    Route::resource('wallets', \App\Http\Controllers\WalletController::class);
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::resource('incomes', \App\Http\Controllers\IncomeController::class);
    Route::resource('expenses', \App\Http\Controllers\ExpenseController::class);
    Route::resource('financial_plans', \App\Http\Controllers\FinancialPlanController::class);
    Route::resource('financial_goals', \App\Http\Controllers\FinancialGoalController::class);
    Route::resource('bills', \App\Http\Controllers\BillController::class);
    Route::resource('recurring_transactions', \App\Http\Controllers\RecurringTransactionController::class);
    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::post('reports/export', [\App\Http\Controllers\ReportController::class, 'export'])->name('reports.export');
    Route::post('recurring_transactions/{recurring_transaction}/execute', [\App\Http\Controllers\RecurringTransactionController::class, 'executeNow'])->name('recurring_transactions.execute');
    Route::post('recurring_transactions/{recurring_transaction}/pause', [\App\Http\Controllers\RecurringTransactionController::class, 'pause'])->name('recurring_transactions.pause');
    Route::post('recurring_transactions/{recurring_transaction}/resume', [\App\Http\Controllers\RecurringTransactionController::class, 'resume'])->name('recurring_transactions.resume');
    Route::post('bill_payments', [\App\Http\Controllers\BillPaymentController::class, 'store'])->name('bill_payments.store');
    Route::post('goal_contributions', [\App\Http\Controllers\GoalContributionController::class, 'store'])->name('goal_contributions.store');
    Route::delete('goal_contributions/{id}', [\App\Http\Controllers\GoalContributionController::class, 'destroy'])->name('goal_contributions.destroy');
    
    Route::get('activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('activity-logs/{id}', [\App\Http\Controllers\ActivityLogController::class, 'show'])->name('activity-logs.show');
    
    Route::get('notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::post('notifications/{id}/mark-read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::delete('notifications/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
});

require __DIR__.'/auth.php';





