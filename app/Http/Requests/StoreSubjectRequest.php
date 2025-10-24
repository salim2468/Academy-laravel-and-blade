<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubjectRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'category_id' => 'required',
            'class' => 'required',
        ];
    }

    public function messages()
    {
        return 
        [
            'name.required' => 'Subject Name is Required',
            'category_id.required' => 'Please select Category',
            'class.required' => 'Please Select Class'
        ];
    }
}
