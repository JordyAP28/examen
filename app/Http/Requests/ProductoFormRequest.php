<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'id_categoria' => 'required|string|exists:categorias,id_categoria',
            'id_stock' => 'required|string|exists:stock,id_stock',
            'nombre' => 'required|string|max:255|unique:productos,nombre',
            'codigo' => 'required|string|max:255|unique:productos,codigo',
            'precio' => 'required|numeric|min:0',
            'activo' => 'nullable|boolean',
        ];
        
        return $rules;
    }
}
