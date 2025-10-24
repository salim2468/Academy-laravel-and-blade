<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoutineRequest extends FormRequest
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
                'category_id' => 'required',
                'subject_id'  => 'required',
                'start_time'  => 'required',
                'end_time'    => 'required',
                'day'         => 'required',
                'shift'       => 'required',
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'Select category',
            'subject_id.required'  => 'Select subject',
            'start_time.required'  => 'Select start time',
            'end_time.required'    => 'Select end time',
            'day.required'         => 'Select day',
            'shift.required'       => 'Select shift',
        ];
    }
}
