<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasAnyRole(['superadmin', 'pengurus']);
    }

    public function rules(): array
    {
        return [
            'division_id'   => 'required|exists:divisions,id',
            'pic_member_id' => 'nullable|exists:members,id',
            'name'          => 'required|string|max:200',
            'description'   => 'nullable|string',
            'start_date'    => 'nullable|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
            // Notice: 'status' is EXCLUDED here. It can only be changed via the transition route.
        ];
    }
}
