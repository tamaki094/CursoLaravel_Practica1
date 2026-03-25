<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;

class UpdateProductRequest extends ApiFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Cambiado a true para permitir la autorización
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return  [
            'sku' => 'required|string|max:64|unique:products,sku,' . $this->route('product')->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categoria,id'
        ];
    }

    public function messages(){
        return [
            "sku.unique" => "El SKU debe ser único.",
            "name.required" => "El nombre es obligatorio.",
            "price.required" => "El precio es obligatorio.",
            "stock.required" => "El stock es obligatorio.",
            "categoria_id.required" => "La categoría es obligatoria."
        ];
    }

}
