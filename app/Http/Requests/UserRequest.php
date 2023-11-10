<?php

namespace App\Http\Requests;

use App\Custom\ErrorRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
                'company_id' => [
                    'sometimes', 'integer', Rule::exists('companies', 'id')->whereNull('deleted_at')
                ],
                'branch_office_id' => [
                    'sometimes', 'integer', Rule::exists('branch_offices', 'id')->whereNull('deleted_at')
                ],
                'region_id' => [
                    'sometimes', 'integer', Rule::exists('regions', 'id')->whereNull('deleted_at')
                ],
                'brand_id' => [
                    'sometimes', 'integer', Rule::exists('brands', 'id')->whereNull('deleted_at')
                ],
            ];
        } else {
            $flexRule = 'required';
            return [
                'limited_attendance' => [$flexRule, 'bool'],
                //foreign required
                'branch_office_id' => [
                    Rule::requiredIf($this->has('limited_attendance') && $this->limited_attendance == 1),
                    'integer',
                    Rule::exists('branch_offices', 'id')->whereNull('deleted_at')
                ],
                'region_id' => [
                    Rule::requiredIf($this->has('limited_attendance') && $this->limited_attendance == 0
                        && is_null($this->brand_id)),
                    'integer',
                    Rule::exists('regions', 'id')->whereNull('deleted_at')
                ],
                'brand_id' => [
                    Rule::requiredIf($this->has('limited_attendance') && $this->limited_attendance == 0
                        && is_null($this->region_id)),
                    'integer',
                    Rule::exists('brands', 'id')->whereNull('deleted_at')
                ],
                'employee_type_id' => [$flexRule, 'integer', Rule::exists('employee_types', 'id')->whereNull('deleted_at')],
                //required
                'name' => [$flexRule, 'string', 'max:50'],
                'surnames' => [$flexRule, 'string', 'max:150'],
                'username' => [$flexRule, 'string', 'max:255', Rule::unique('users')->whereNull('deleted_at')],
                'password' => [$flexRule, 'string', 'max:255'],
                'cell_phone_number' => [$flexRule, 'string', 'max:15'],
                'start_date' => [$flexRule, 'date', 'date_format:Y-m-d'],
                'segment' => [$flexRule, 'string', 'max:100'],
                //nullable
                'birthdate' => ['nullable', 'date', 'date_format:Y-m-d'],
                'profile_picture' => ['nullable', 'file'],
                'role' => ['nullable', 'string', Rule::exists('roles', 'name')],
                // 'branch_office_number' => ['nullable', 'integer', 'min:0', 'max:65535'], ***BE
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
