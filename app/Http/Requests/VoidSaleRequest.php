<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class VoidSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cashier_id' => 'required|uuid',
            'occurred_at' => 'required|date',
            'reason' => 'nullable|string',
        ];
    }
}
