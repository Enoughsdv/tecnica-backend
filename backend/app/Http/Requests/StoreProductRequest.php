<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => "El campo 'name' es obligatorio",
            'name.string' => "El campo 'name' debe ser texto",
            'name.max' => "El campo 'name' no debe exceder 255 caracteres",
            'description.required' => "El campo 'description' es obligatorio",
            'description.string' => "El campo 'description' debe ser texto",
            'price.required' => "El campo 'price' es obligatorio",
            'price.numeric' => "El campo 'price' debe ser un número",
            'price.min' => "El campo 'price' debe ser mayor a 0",
            'stock.required' => "El campo 'stock' es obligatorio",
            'stock.numeric' => "El campo 'stock' debe ser un número",
            'stock.min' => "El campo 'stock' debe ser mayor a 0",
            'category_id.required' => "El campo 'category_id' es obligatorio",
            'category_id.exists' => "La categoría seleccionada no existe",
        ];
    }
}
