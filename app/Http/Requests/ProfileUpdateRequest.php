<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->user()->id;
        return [
            'first_name'    => ['required','string','max:100'],
            'last_name'     => ['required','string','max:100'],
            'username'      => ['required','string','max:100','alpha_dash',"unique:users,username,$id"],
            'email'         => ['required','email','max:255',"unique:users,email,$id"],
            'phone'         => ['nullable','regex:/^(\+213\d{9}|0(5|6|7)\d{8})$/'],
            'date_of_birth' => ['nullable','date'],
            'occupation'    => ['nullable','string','max:150'],
            'society'       => ['nullable','string','max:150'],
        ];
    }
}
