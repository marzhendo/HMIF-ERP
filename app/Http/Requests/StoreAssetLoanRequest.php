<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['superadmin', 'pengurus']);
    }

    public function rules(): array
    {
        return [
            'member_id'   => 'required|exists:members,id',
            'event_id'    => 'nullable|exists:events,id',
            'borrowed_at' => 'required|date',
            'due_date'    => 'required|date|after_or_equal:borrowed_at',
            'notes'       => 'nullable|string',
        ];
    }
}
