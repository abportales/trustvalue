<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BranchOfficeRequest extends FormRequest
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
        if ($this->getMethod() == 'GET') { //index
            return [
                'region_id' => ['sometimes', 'integer', Rule::exists('regions', 'id')->whereNull('deleted_at')],
            ];
        } else {
            $flexRule = ($this->getMethod() == 'POST') ? 'required' : 'sometimes';
            return [
                'name' => [$flexRule, 'string', 'max:100'], //Rule::unique('branch_offices', 'name')->whereNull('deleted_at')],
                'number' => [$flexRule, 'integer', 'min:0', 'max:65535'],
                'region_id' => [$flexRule, 'integer', Rule::exists('regions', 'id')->whereNull('deleted_at')],
                'latitude' => [$flexRule, 'string', 'max:25'],
                'longitude' => [$flexRule, 'string', 'max:25'],
                'full_address' => ['nullable', 'string', 'max:255'],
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
