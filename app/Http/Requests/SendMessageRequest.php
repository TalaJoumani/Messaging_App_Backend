<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SendMessageRequest extends FormRequest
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
            'chat_id'=>'required|exists:chats,id',
            'user_receiver'=>'nullable|exists:users,id',
            'text'=>'required|string',
        ];
    }

    public function messages():array
    {
        return [
            'chat_id.exists'=>'this chat not found',
            'chat_id.required'=>'you must enter chat number',
            'text.required'=>'can not send empty message',
        ];
    }
}
