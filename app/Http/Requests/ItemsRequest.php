<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class ItemsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code_no' => 'required',
            'name' => 'required',

            'image' => [
                'required',
                File::image()->max(2 * 1024),
            ],

            'image_2' => [
                'nullable',
                File::image()->max(2 * 1024),
            ],

            'image_3' => [
                'nullable',
                File::image()->max(2 * 1024),
            ],

            'image_4' => [
                'nullable',
                File::image()->max(2 * 1024),
            ],

            'price' => 'required|numeric',
            'discount' => 'required|numeric',
            'in_stock' => 'required|integer',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
        ];
    }
}