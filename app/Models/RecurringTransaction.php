<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecurringTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'category_id',
        'type',
        'title',
        'amount',
        'frequency',
        'interval_value',
        'start_date',
        'end_date',
        'max_occurrences',
        'executed_count',
        'next_run_at',
        'last_run_at',
        'auto_execute',
        'status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'interval_value' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'max_occurrences' => 'integer',
            'executed_count' => 'integer',
            'next_run_at' => 'datetime',
            'last_run_at' => 'datetime',
            'auto_execute' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(RecurringTransactionLog::class);
    }
}
