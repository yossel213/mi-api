<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'nullable|integer|min:0',
            'category'    => 'nullable|string|max:100',
            'is_active'   => 'nullable|boolean',
        ];

        // En update, todos los campos son opcionales
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules = array_map(fn($rule) => str_replace('required|', 'sometimes|', $rule), $rules);
        }

        return $rules;
    }

    // Respuesta JSON en caso de error de validación
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
