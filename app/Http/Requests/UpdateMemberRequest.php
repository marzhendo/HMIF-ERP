<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // the route parameter is passed as the Member model instance due to route model binding
        $memberId = $this->route('member')->id ?? $this->route('member');
        
        return [
            'nim'      => 'required|string|max:20|unique:members,nim,' . $memberId,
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
