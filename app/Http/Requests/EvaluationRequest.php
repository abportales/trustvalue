<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EvaluationRequest extends FormRequest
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
                'title' => ['required', 'string', 'max:100', Rule::unique('evaluations', 'title')->whereNull('deleted_at')],
                'elaborated' => ['required', 'string', 'max:100'],
                'application_date' => ['required', 'date'],
                'receiver_user_id' => ['required', 'array', 'min:1'],
                'receiver_user_id.*' => ['required', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],

            ];
        }
        if ($this->getMethod() == 'PUT') { //update
            return [
                'title' => ['sometimes', 'string', 'max:100'], //, Rule::unique('evaluations', 'title')->whereNull('deleted_at')],
                'elaborated' => ['sometimes', 'string', 'max:100'],
                'application_date' => ['sometimes', 'date'],
                'receiver_user_id' => ['sometimes', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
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
