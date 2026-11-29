<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRentalItemRequest extends FormRequest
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
            'item_name'            => ['required', 'string', 'max:'.VALIDATION_STRING_MAX],
            'category_id'          => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'description'          => ['nullable', 'string'],
            'rental_price_per_day' => ['required', 'integer', 'min:1'],
            'deposit_amount'       => ['sometimes', 'integer', 'min:0'],
            'is_active'            => ['sometimes', 'boolean'],
        ];
    }
}
