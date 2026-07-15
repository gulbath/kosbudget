<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancialPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'month',
        'year',
        'total_income',
        'total_budget',
        'remaining_budget',
        'budget_health',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_income' => 'decimal:2',
            'total_budget' => 'decimal:2',
            'remaining_budget' => 'decimal:2',
            'month' => 'integer',
            'year' => 'integer',
            'budget_health' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function budgetAllocations(): HasMany
    {
        return $this->hasMany(BudgetAllocation::class);
    }
}
