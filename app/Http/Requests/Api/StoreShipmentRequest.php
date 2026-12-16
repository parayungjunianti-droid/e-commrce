<?php

namespace App\Http\Requests\Api;

use App\Models\Shipment;
use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Shipment::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'exists:orders,id'],
        ];
    }

    public function idempotencyKey(): string
    {
        return (string) $this->header('Idempotency-Key');
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function ($validator): void {
                $key = $this->idempotencyKey();

                if ($key === '' || strlen($key) > 64) {
                    $validator->errors()->add(
                        'idempotency_key',
                        'Header Idempotency-Key wajib diisi, maksimal 64 karakter.',
                    );
                }
            },
        ];
    }
}
