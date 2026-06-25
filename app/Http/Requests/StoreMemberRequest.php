<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nim'      => 'required|string|max:20|unique:members,nim',
            'name'     => 'required|string|max:100',
            'angkatan' => 'required|digits:4',
            'division' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'status'   => 'required|in:aktif,alumni,non-aktif',
            'phone'    => 'nullable|string|max:20',
            'photo'    => 'nullable|image|max:2048',
        ];
    }
}
