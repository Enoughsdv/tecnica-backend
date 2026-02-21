<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|numeric|min:0',
            'category_id' => 'sometimes|integer|exists:categories,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.string' => "El campo 'name' debe ser texto",
            'name.max' => "El campo 'name' no debe exceder 255 caracteres",
            'description.string' => "El campo 'description' debe ser texto",
            'price.numeric' => "El campo 'price' debe ser un número",
            'price.min' => "El campo 'price' debe ser mayor a 0",
            'stock.numeric' => "El campo 'stock' debe ser un número",
            'stock.min' => "El campo 'stock' debe ser mayor a 0",
            'category_id.exists' => "La categoría seleccionada no existe",
        ];
    }
}
