<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BuyLicenseRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() != null; }

    public function rules(): array
    {
        return [
            'product_id' => ['required','integer','exists:products,id',
                // enforce “no existing license” rule:
                Rule::unique('licenses','product_id')->where(fn($q) => $q->where('user_id', $this->user()->id)),
            ],
            'pack_quantities' => ['required','array','min:1'],
            'pack_quantities.*' => ['integer','min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.unique' => 'You already have a license for this product. Use extend/renew or buy slots.',
        ];
    }
}