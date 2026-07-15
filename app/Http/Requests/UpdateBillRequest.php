<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'wallet_id' => ['nullable', 'exists:wallets,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:bill,subscription'],
            'amount' => ['required', 'numeric', 'min:1'],
            'billing_cycle' => ['required', 'in:weekly,monthly,quarterly,yearly'],
            'next_due_date' => ['required', 'date'],
            'reminder_days' => ['required', 'integer', 'min:0', 'max:30'],
            'auto_create_expense' => ['boolean'],
            'auto_pay' => ['boolean'],
            'status' => ['required', 'in:active,paused,completed,cancelled'],
            'description' => ['nullable', 'string'],
        ];
    }
}
