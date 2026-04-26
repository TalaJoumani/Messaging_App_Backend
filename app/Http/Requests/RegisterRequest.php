<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'brith'=>'required|Date',
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif',
            'phone' => 'required|max:10',
            'password' => 'required|min:5',
            'status'=>'string|max:255',
        ];
    }
}
