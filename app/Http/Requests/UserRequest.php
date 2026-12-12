<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
         'last_name'=>['required', 'min:2','max:10'],//at least 1 character, can do max
         'first_name'=>['required'],
         'email'=>['required', 'email', 'ends_with:@iskolarngbayan.pup.edu.ph']//can also put 'numeric'
        ];
    }
    public function messages(){
        return[
            'last_name.required'=>"input last name broo",
            'last_name.min'=>"AT LEAsT 2 BRO"

        ];
    }
}
