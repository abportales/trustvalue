<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SurveyRequest extends FormRequest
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
                'user_id' => ['sometimes', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
                'brand_id' => ['sometimes', 'integer', Rule::exists('brands', 'id')->whereNull('deleted_at')],
                'start_date' => 'sometimes|date|date_format:Y-m-d|before_or_equal:end_date',
                'end_date' => 'sometimes|date|date_format:Y-m-d|after_or_equal:start_date',
                'missings' => 'sometimes|integer|min:0|max:1',
            ];
        }
        if ($this->getMethod() == 'POST') { //store
            return [
                'name' => ['required', 'string', 'max:100', Rule::unique('surveys', 'name')->whereNull('deleted_at')],
                'receiver_user_id' => ['required', 'array', 'min:1'],
                'receiver_user_id.*' => ['required', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
                'question' => ['required', 'array', 'min:1'],
                'question.*.name' => ['required', 'string', 'max:255'],
                'question.*.is_boolean' => ['required', 'boolean'],
            ];
        }
        if ($this->getMethod() == 'PUT') { //update
            return [
                'name' => ['sometimes', 'string', 'max:100', Rule::unique('surveys', 'name')->whereNull('deleted_at')],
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
