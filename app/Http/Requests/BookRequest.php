<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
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
            'matter_id' => 'required',
            'author_id' => 'required',
            'editorial_id' => 'required',
            'name' => 'required',
            'quantity' => 'required',
            'year_publication' => 'required',
            'page_number' => 'required',
            'description' => '',
        ];
    }
}
