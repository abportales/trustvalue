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
        /** @var App\Models\Evaluation $this */
        if ($this->getMethod() == 'GET') { //index
            return [
                'user_id' => ['sometimes', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
                'brand_id' => ['sometimes', 'integer', Rule::exists('brands', 'id')->whereNull('deleted_at')],
                'start_date' => 'sometimes|date|date_format:Y-m-d|before_or_equal:end_date',
                'end_date' => 'sometimes|date|date_format:Y-m-d|after_or_equal:start_date',
                'paginate' => 'sometimes|integer|min:10|max:1000',
                'missings' => 'sometimes|integer|min:0|max:1',
            ];
        }
        if ($this->getMethod() == 'POST') { //store
            return [
                'title' => ['required', 'string', 'max:100', Rule::unique('evaluations', 'title')->whereNull('deleted_at')],
                'elaborated' => ['required', 'string', 'max:100'],
                'application_date' => ['required', 'date'],
                'receiver_user_id' => ['required', 'array', 'min:1'],
                'receiver_user_id.*' => ['required', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
                'questions' => ['required', 'array', 'min:1'],
                'questions.*.question' => ['required', 'string', 'max:255'],
                'questions.*.answer_a' => ['required', 'string', 'max:255'],
                'questions.*.answer_b' => ['required', 'string', 'max:255'],
                'questions.*.answer_c' => ['required', 'string', 'max:255'],
                'questions.*.answer_d' => ['required', 'string', 'max:255'],
                'questions.*.correct_answer' => ['required', 'string', 'max:1'],
                'questions.*.comment' => ['required', 'string', 'max:255'],
            ];
        }
        if ($this->getMethod() == 'PUT') { //update
            return [
                'title' => ['sometimes', 'string', 'max:100', Rule::unique('evaluations', 'title')->whereNull('deleted_at')],
                'elaborated' => ['sometimes', 'string', 'max:100'],
                'application_date' => ['sometimes', 'date'],
            ];
        }
    }

    /**
     * use Illuminate\Contracts\Validation\Validator;
     * este metodo sobreescribe el de laravel y nos da la opcion de personalizar la respuesta api
     */
    public function failedValidation(Validator $validator)
    {
        /** @var \Illuminate\Http\Request $this */
        ErrorRequest::getErrors($validator->errors(), $this->route()?->getName());
    }
}
