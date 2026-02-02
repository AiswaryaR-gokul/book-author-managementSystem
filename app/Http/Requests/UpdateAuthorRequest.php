<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAuthorRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'biography' => ['nullable', 'string'],
            'email' => [
                'required',
                'email',
                Rule::unique('authors')->ignore($this->author)
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ];
    }
}