<?php

namespace App\Http\Requests\Slot;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'staff_id' => 'nullable|integer',
            'service_id' => 'required|integer',
            'date' => 'required|date_format:Y-m-d',
        ];
    }
}
