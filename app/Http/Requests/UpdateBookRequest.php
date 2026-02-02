<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'isbn' => [
                'required',
                'string',
                Rule::unique('books')->ignore($this->book)
            ],
            'publication_year' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'price' => ['required', 'numeric', 'min:0'],
            'author_id' => ['required', 'exists:authors,id'],
        ];
    }
}