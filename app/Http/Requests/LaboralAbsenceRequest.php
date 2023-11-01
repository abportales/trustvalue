<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use App\Models\LaboralAbsence;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LaboralAbsenceRequest extends FormRequest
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
            'reason' => ['required', Rule::in(LaboralAbsence::REASONS)],
            'description' => ["required_if:reason,=,incapacidad", 'string', 'max:255'],
            'evidence' => ['sometimes', 'file'],
            'start_vacation_date' => 'required_if:reason,=,vacaciones|date|date_format:Y-m-d|before_or_equal:end_vacation_date',
            'end_vacation_date' => 'required_if:reason,=,vacaciones|date|date_format:Y-m-d|after_or_equal:start_vacation_date',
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
