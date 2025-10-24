<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStaffRequest extends FormRequest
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
            'full_name'             => 'required | min:3',
            'email'                => 'required | email | unique:users,email',
            'subject_id'           => 'required',
            'gender'               => 'required',
            'mobile_number'         => 'required | unique:staffs,mobileNumber',
            'temporary_address'     => 'required',
            'permanent_address'     => 'required',
            'employement_type'     => 'required',
            'job_role'             => 'required',
            'qualification'        => 'required',
            'joined_date'          => 'required',
            'salary'               => 'required',
            'years_of_experience'  => 'required',
            'dob'                  => 'required',
        ];
    }
    public function messages(){
        return [
            'full_name.min' => 'Name must be at least 3 characters, please enter valid name',
            'gender.required' => 'Select gender',
        ];
    }
}
