<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogRequest extends FormRequest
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
            'title' =>['required', 'max:255'],
            'description'=>['nullable','max:255'],
            'category'=>['nullable','exists:categories,id'],
            'body' =>['required'],
            'user_id' => [ 'required',Rule::exists('users', 'id')->whereNull('deleted_at')
]
        ];
    }
}
