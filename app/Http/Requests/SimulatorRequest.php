<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimulatorRequest extends FormRequest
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
        if ($this->getMethod() == 'POST') { //store
            return [
                'branch_office_id' => [
                    'required', 'integer',
                    Rule::exists('branch_offices', 'id')->whereNull('deleted_at'),
                    Rule::unique('simulators', 'branch_office_id')->whereNull('deleted_at')
                ],
                'total_amount' => ['required_without:products', 'regex:/^\d+(\.\d{1,2})?$/', 'numeric', 'min:1'],
                'products' => ['required_without:total_amount', 'array', 'min:1'],
                'products.*.id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
                'products.*.amount' => ['required', 'regex:/^\d+(\.\d{1,2})?$/'],
                'products.*.pieces' => ['required', 'integer'],
            ];
        }
        if ($this->getMethod() == 'PUT') { //update
            return [
                'total_amount' => ['required_without:products', 'regex:/^\d+(\.\d{1,2})?$/', 'numeric', 'min:1'],
                'products' => ['required_without:total_amount', 'array', 'min:1'],
                'products.*.id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
                'products.*.amount' => ['required', 'regex:/^\d+(\.\d{1,2})?$/'],
                'products.*.pieces' => ['required', 'integer'],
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
