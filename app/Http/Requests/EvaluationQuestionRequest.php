<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EvaluationQuestionRequest extends FormRequest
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
            'evaluation_id' => [$flexRule, 'integer', Rule::exists('evaluations', 'id')->whereNull('deleted_at')],
            'question' => [$flexRule, 'string', 'max:255'],
            'answer_a' => [$flexRule, 'string', 'max:255'],
            'answer_b' => [$flexRule, 'string', 'max:255'],
            'answer_c' => [$flexRule, 'string', 'max:255'],
            'answer_d' => [$flexRule, 'string', 'max:255'],
            'correct_answer' => [$flexRule, 'string', 'max:1'],
            'comment' => [$flexRule, 'string', 'max:255'],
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
