<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['superadmin', 'pengurus']);
    }

    public function rules(): array
    {
        return [
            'code'      => 'required|string|max:20|unique:assets,code',
            'name'      => 'required|string|max:200',
            'category'  => 'nullable|string|max:100',
            'quantity'  => 'required|integer|min:1',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
            'notes'     => 'nullable|string',
        ];
    }
}
