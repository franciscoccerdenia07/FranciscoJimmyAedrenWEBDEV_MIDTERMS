<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
    public function rules(User $user): array
    {
        return [
            'first_name' => ['required'],
            'last_name' => ['required', 'min:2'],
            'email' => ['required', 'email', Rule::unique('users','email')->ignore($user->id)] 
        ];
    }

    public function messages(){
        return[
            'email.unique' => 'This Email is already taken.'
        ];
    }
}
