<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['superadmin', 'pengurus']);
    }

    public function rules(): array
    {
        return [
            'type'        => 'required|in:income,expense',
            'amount'      => 'required|numeric|min:1|max:999999999.99',
            'description' => 'required|string|max:255',
            'date'        => 'required|date|before_or_equal:today',
            'event_id'    => 'nullable|exists:events,id',
            'proof'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }
}
