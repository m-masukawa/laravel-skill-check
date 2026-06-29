<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price'       => ['required', 'integer', 'min:0'],
        ];
    }
}