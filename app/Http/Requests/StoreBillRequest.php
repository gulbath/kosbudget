<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBillRequest extends FormRequest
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
            'due_date' => ['required', 'date'],
            'reminder_days' => ['required', 'integer', 'min:0', 'max:30'],
            'auto_create_expense' => ['boolean'],
            'auto_pay' => ['boolean'],
            'description' => ['nullable', 'string'],
        ];
    }
}
