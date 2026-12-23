<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'external_reference' => ['required', 'string', 'max:100'],
            'customer_email'     => ['required', 'email:rfc', 'max:255'],
            'currency'           => ['required', 'string', 'size:3', 'uppercase'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.sku'        => ['required', 'string', 'max:64'],
            'items.*.quantity'   => ['required', 'integer', 'min:1', 'max:1000'],
            'items.*.unit_price' => ['required', 'integer', 'min:0'], // stored in cents
        ];
    }
}