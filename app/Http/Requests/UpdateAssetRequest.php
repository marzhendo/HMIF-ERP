<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['superadmin', 'pengurus']);
    }

    public function rules(): array
    {
        return [
            'code'      => ['required', 'string', 'max:20', Rule::unique('assets')->ignore($this->asset)],
            'name'      => 'required|string|max:200',
            'category'  => 'nullable|string|max:100',
            'quantity'  => 'required|integer|min:1',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
            'status'    => 'required|in:available,borrowed,maintenance',
            'notes'     => 'nullable|string',
        ];
    }
}
