<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddUserRequest extends FormRequest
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
            
                'first_name' => ['required', 'max:128'],
                'last_name' => ['required', 'min:2', 'max:128'],
                'email' => ['required', 'email', Rule::unique('users','email')] 
        ];
    }

    public function messages(){
        return[
            'email.unique' => 'This Email is already taken.'
        ];
    }
}
