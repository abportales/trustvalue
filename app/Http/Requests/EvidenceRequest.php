<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EvidenceRequest extends FormRequest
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
                'paginate' => 'sometimes|integer|min:10|max:1000',
            ];
        } else { //STORE
            return [
                'subject' => ['required', 'string', 'max:100'],
                'message' => ['required', 'string', 'max:255'],
                'image_one' => ['sometimes', 'file'],
                'image_two' => ['sometimes', 'file'],
                'image_three' => ['sometimes', 'file'],
                'audio' => ['sometimes', 'file'],
                'video' => ['sometimes', 'file'],
                'date' => ['sometimes', 'date_format:Y-m-d H:i:s'],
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
