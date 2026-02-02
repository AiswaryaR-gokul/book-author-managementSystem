<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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
            'isbn' => ['required', 'string', 'unique:books,isbn'],
            'publication_year' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'price' => ['required', 'numeric', 'min:0'],
            'author_id' => ['required', 'exists:authors,id'],
        ];
    }

    public function messages()
    {
        return [
            'author_id.required' => 'Please select an author',
            'author_id.exists' => 'Selected author does not exist',
            'isbn.unique' => 'This ISBN is already registered',
        ];
    }
}