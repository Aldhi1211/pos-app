<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class CorrectTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'occurred_at' => ['required', 'date'],
            'user_id'     => ['required', 'uuid'],
            'lines'       => ['required', 'array', 'min:1'],
            'lines.*.product_id' => ['required', 'uuid'],
            'lines.*.stock_batch_id' => ['nullable', 'uuid'],
            'lines.*.qty' => ['nullable', 'numeric'],
            'lines.*.delta_selling' => ['required', 'numeric'],
            'lines.*.delta_cost'    => ['required', 'numeric'],
        ];
    }
    public function toPayload(): array
    {
        return [
            'occurred_at' => new Carbon($this->occurred_at),
            'user_id'     => $this->user_id,
            'lines'       => $this->lines,
        ];
    }
}
