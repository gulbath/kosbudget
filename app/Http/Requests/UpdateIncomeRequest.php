<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateIncomeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'wallet_id' => [
                'required',
                Rule::exists('wallets', 'id')->where(function ($query) {
                    $query->where('user_id', $this->user()->id)->where('is_active', true);
                }),
            ],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('type', 'income')->where(function ($q) {
                        $q->where('user_id', $this->user()->id)->orWhereNull('user_id');
                    });
                }),
            ],
            'amount' => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,bank_transfer,e_wallet,other'],
            'tag' => ['nullable', 'string', 'max:255'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'note' => ['nullable', 'string'],
        ];
    }
}
