<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

use function Psy\debug;

class UpdateCategoryRequest extends FormRequest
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
        $category = $this->route('category');
        Log::debug(json_encode($category->id));
        return 
        [
            'name'.$category->id => 'required',
        ];
    }

    public function messages () {
        $category = $this->route('category');
        return 
        [
            'name'.$category->id.'.required' => 'Category Name is Required'
        ];
    }
}
