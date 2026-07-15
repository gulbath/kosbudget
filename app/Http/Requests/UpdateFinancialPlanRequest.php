<?php
declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFinancialPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'total_income' => ['required', 'numeric', 'min:0'],
            'allocations' => ['nullable', 'array'],
            'allocations.*.category_id' => ['required', 'exists:categories,id'],
            'allocations.*.allocated_amount' => ['required', 'numeric', 'min:0'],
            'allocations.*.warning_percentage' => ['required', 'integer', 'min:50', 'max:100'],
        ];
    }
}
