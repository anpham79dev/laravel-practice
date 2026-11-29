<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search'    => ['nullable', 'string', 'max:'.VALIDATION_STRING_MAX],
            'is_active' => ['sometimes', 'boolean'],
            'sort'      => ['sometimes', Rule::in(['shop_name', 'created_at'])],
            'direction' => ['sometimes', Rule::in(SORT_DIRECTIONS)],
            'per_page'  => ['sometimes', 'integer', 'min:1', 'max:'.PAGINATION_PER_PAGE_MAX],
            'page'      => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
