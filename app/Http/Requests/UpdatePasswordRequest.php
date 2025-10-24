<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UpdatePasswordRequest extends FormRequest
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
            'oldPassword' => ['required'],
            'newPassword' => ['required', 'min:5'],
        ];
    }

    public function messages()
    {
        return [
            'oldPassword.required' => 'Required felid',
            'newPassword.required' => 'Required feild',
            'newPassword.min' => 'Minimum 5 characters required',
        ];
    }

    public function withValidator($validator) 
    {
        $validator->after(function ($validator) {
            if(!$this->verifyPassword()) {
                $validator->errors()->add('oldPassword', 'Password incorrect.');
                return;
            }
            if ($this->samePassword()) {
                $validator->errors()->add('newPassword', 'Password should be different from old one.');
            }
        });
    }

    protected function verifyPassword(): bool
    {
        return Hash::check($this->input('oldPassword'), auth()->user()->password);
    }

    protected function samePassword(): bool
    {
        return $this->oldPassword === $this->newPassword;
    }
}
