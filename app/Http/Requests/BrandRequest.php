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
        if ($this->getMethod() == 'GET') {
            return [
                'company_id' => ['sometimes', 'integer', Rule::exists('companies', 'id')->whereNull('deleted_at')],
            ];
        }
        if ($this->getMethod() == 'POST') {
            return [
                'name' => [
                    'required', 'string', 'max:100', Rule::unique('brands', 'name')
                        ->where('company_id', $this->company_id)
                        ->whereNull('deleted_at')
                ],
                'company_id' => ['required', 'integer', Rule::exists('companies', 'id')->whereNull('deleted_at')],
                'description' => ['nullable', 'string', 'max:255'],
                'color' => ['nullable', 'string', 'max:25'],
            ];
        }
        if ($this->getMethod() == 'PUT' || $this->getMethod() == 'PATCH') {
            return [
                'name' => [
                    'required_with:company_id', 'string', 'max:100', Rule::unique('brands', 'name')
                        ->where('company_id', $this->company_id)
                        ->whereNull('deleted_at')
                ],
                'company_id' => ['required_with:name', 'integer', Rule::exists('companies', 'id')->whereNull('deleted_at')],
                'description' => ['nullable', 'string', 'max:255'],
                'color' => ['nullable', 'string', 'max:25'],
            ];
        }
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
