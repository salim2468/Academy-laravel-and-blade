<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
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
            'citizenShipFrontSide' => 'image|mimes:jpeg,png,jpg|max:2048',
            'citizenShipBackSide' => 'image|mimes:jpeg,png,jpg|max:2048',
            'sCertificate' => 'image|mimes:jpeg,png,jpg|max:2048',
            'sMarksheet' => 'image|mimes:jpeg,png,jpg|max:2048',
            'cCertificate' => 'image|mimes:jpeg,png,jpg|max:2048',

        ];
    }

    public function messages()
    {
        return [
            'citizenShipFrontSide.image' =>  'Please select Image of type .jpg, jpeg,png',
            'citizenShipBackSide.image'  =>  'Please select Image of type .jpg, jpeg,png',
            'sCertificate.image'  =>  'Please select Image of type .jpg, jpeg,png',
            'sMarksheet.image'  =>  'Please select Image of type .jpg, jpeg,png',
            'cCertificate.image'  =>  'Please select Image of type .jpg, jpeg,png',

        ];
    }
}
