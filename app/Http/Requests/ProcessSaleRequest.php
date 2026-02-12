<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Application\Sales\Commands\ProcessSaleCommand;
use App\Application\Sales\DTO\SaleLineDTO;

final class ProcessSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'outlet_id' => 'required|uuid',
            'cashier_id' => 'required|uuid',
            'payment_method' => 'required|string',
            'occurred_at' => 'required|date',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'required|uuid',
            'lines.*.qty' => 'required|numeric|min:0.001',
            'lines.*.selling_price' => 'required|numeric|min:0',
        ];
    }

    public function toCommand(): ProcessSaleCommand
    {
        return new ProcessSaleCommand(
            outletId: $this->outlet_id,
            cashierId: $this->cashier_id,
            paymentMethod: $this->payment_method,
            occurredAt: new \DateTimeImmutable($this->occurred_at),
            lines: collect($this->lines)->map(
                fn($line) => new SaleLineDTO(
                    productId: $line['product_id'],
                    qty: (string) $line['qty'],
                    sellingPrice: (string) $line['selling_price'],
                )
            )->toArray()
        );
    }
}
