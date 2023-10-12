<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'brand_id' => ['sometimes', 'integer', Rule::exists('brands', 'id')->whereNull('deleted_at')],
            'image' => ['sometimes', 'file'],
            'name' => ['sometimes', 'string', 'max:100'], // Rule::unique('products', 'name')->whereNull('deleted_at')],
            'price' => ['sometimes', 'regex:/^\d+(\.\d{1,2})?$/'], 'min:0',
            'concept' => ['sometimes', 'string', 'max:255'],
            'ingredients' => ['sometimes', 'string', 'max:255'],
            'keywords' => ['sometimes', 'string', 'max:255'],
            'last_message' => ['sometimes', 'string', 'max:255'],
            'subbrand' => ['sometimes', 'string', 'max:100'],
        ];
    }

    /**
     * use Illuminate\Contracts\Validation\Validator;
     * este metodo sobreescribe el de laravel y nos da la opcion de personalizar la respuesta api
     */
    public function failedValidation(Validator $validator)
    {
        ErrorRequest::getErrors($validator->errors(), $this->route()?->getName());
    }
}
