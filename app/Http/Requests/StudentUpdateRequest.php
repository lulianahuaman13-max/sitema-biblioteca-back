<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentUpdateRequest extends FormRequest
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
            'type_student_id' => 'required',
            'degree_id' => 'required',
            'section_id' => 'required',
            'dni' => 'required|'. Rule::unique('students')->ignore($this->id),
            'name' => 'required',
            'last_name' => 'required',
            'address' => '',
            'email' => '',
            'phone' => '',
        ];
    }

    public function messages()
    {
        return [
            'dni.unique' => 'El DNI del estudiante ya ha sido registrado.',
        ];
    }
}
