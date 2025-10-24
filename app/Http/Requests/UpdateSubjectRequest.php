<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubjectRequest extends FormRequest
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
        $subject = $this->route('subject');
        return [
            'name'.$subject->id => 'required',
        ];
    }

    public function messages(){
        $subject = $this->route('subject');
        return 
        [
            'name'.$subject->id.'.required' => 'Name of Subject is Required'
        ];
    }
}
