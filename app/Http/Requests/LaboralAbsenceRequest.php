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
        /** @var App\Models\LaboralAbsence $this */
        if ($this->getMethod() == 'GET') { //index
            return [
                'user_id' => ['sometimes', 'integer', Rule::exists('users', 'id')->whereNull('deleted_at')],
                'brand_id' => ['sometimes', 'integer', Rule::exists('brands', 'id')->whereNull('deleted_at')],
                'start_date' => 'sometimes|date|date_format:Y-m-d|before_or_equal:end_date',
                'end_date' => 'sometimes|date|date_format:Y-m-d|after_or_equal:start_date',
                'paginate' => 'sometimes|integer|min:10|max:1000',
            ];
        } else { //STORE
            return [
                'reason' => ['required', Rule::in(LaboralAbsence::REASONS)],
                'description' => ["required_if:reason,=,incapacidad", 'string', 'max:255'],
                'evidence' => ['sometimes', 'file'],
                'start_vacation_date' => 'required_if:reason,=,vacaciones|date|date_format:Y-m-d|after:today|before_or_equal:end_vacation_date',
                'end_vacation_date' => 'required_if:reason,=,vacaciones|date|date_format:Y-m-d|after_or_equal:start_vacation_date',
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
