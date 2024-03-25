<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LaboralAttendanceRequest extends FormRequest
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
            ];
        } else {
            $flexRule = ($this->getMethod() == 'POST') ? 'required' : 'sometimes';
            return [
                'start_work_day' => ['sometimes', 'date_format:Y-m-d H:i:s'],
                'end_work_day' => ['sometimes', 'date_format:Y-m-d H:i:s'],
                'latitude' => [$flexRule, 'string', 'max:25'],
                'longitude' => [$flexRule, 'string', 'max:25'],
                'sold_pieces' => ['nullable', 'integer', 'min:0'],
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
