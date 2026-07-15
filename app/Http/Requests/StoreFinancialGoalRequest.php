<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFinancialGoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:emergency_fund,laptop,vehicle,vacation,education,house,other'],
            'target_amount' => ['required', 'numeric', 'min:1'],
            'priority' => ['required', 'in:high,medium,low'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'description' => ['nullable', 'string'],
        ];
    }
}
