<?php

namespace App\Http\Requests\Api;

use App\Enums\LicenseStatus;
use App\Models\License;
use Illuminate\Foundation\Http\FormRequest;

class BuySlotsRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() != null; }

    public function rules(): array
    {
        return [
            'product_id'      => ['required','integer','exists:products,id'],
            'pack_quantities' => ['required','array','min:1'],
            'pack_quantities.*' => ['integer','min:0'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function($v){
            $license = License::where('user_id',$this->user()->id)
                ->where('product_id',$this->input('product_id'))
                ->first();

            if (! $license) {
                $v->errors()->add('product_id','No license exists for this product.');
                return;
            }
            if ($license->status !== LicenseStatus::Active) {
                $v->errors()->add('product_id','License is not active. Renew or extend first.');
            }
        });
    }
}
