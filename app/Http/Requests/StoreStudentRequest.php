<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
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
            'fullName' => ['required','min:3'],
            'email' => 'required | email | unique:users,email',
            'gender' => ['required'],
            'mobileNumber' => 'required | unique:students,mobileNumber',
            'temporaryAddress' => 'required',
            'permanentAddress' => 'required',
            'parentName' => ['required','min:3'],
            'parentMobileNumber' => 'required | unique:students,parentMobileNumber',
            'faculty' => 'required',
            'shift' => 'required | in:Morning,Day',
            'code' => 'required | in:SPM,SPD,SBM,SBD,MM,MD',
            'grade' => 'required | in:11,12',
            'program' => 'required',
            'category_id' => 'required',
        ];
    }

    public function messages(){
        return [
            'fullName.min' => 'Name must be at least 3 characters, please enter valid name',
            'gender.required' => 'Select gender',
        ];
    }
}
