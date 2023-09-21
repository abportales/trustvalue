<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BrandRequest extends FormRequest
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
        $flexRule = ($this->getMethod() == 'POST') ? 'required' : 'sometimes';
        return [
            'name' => [$flexRule, 'string', 'max:100', Rule::unique('brands', 'name')->whereNull('deleted_at')],
            'company_id' => [$flexRule, 'integer', Rule::exists('companies', 'id')->whereNull('deleted_at')],
            'description' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:25'],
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
