<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id'          => 'required|exists:categories,id',
            'name'                 => 'required|string|max:255',
            'description'          => 'nullable|string',
            'price'                => 'required|numeric|min:0',
            'stock'                => 'required|integer|min:0',
            'sku'                  => 'nullable|string|max:255',
            'sunlight_requirement' => 'nullable|string',
            'watering_frequency'   => 'nullable|string',
            'difficulty_level'     => 'nullable|string',
            'is_active'            => 'required|boolean',
            'image'                => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096' //  Regla para la imagen
        ];
    }
}
