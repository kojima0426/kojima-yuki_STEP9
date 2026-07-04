<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    // お問い合わせフォームのバリデーションルールを設定
    public function rules(): array
    {
    return [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'required|string',
    ];
    }

    //エラーメッセージ
    public function messages(): array
{
    return [
        'name.required' => '名前は必須です。',
        'name.max' => '名前は255文字以内で入力してください。',
        'email.required' => 'メールアドレスは必須です。',
        'email.max' => 'メールアドレスは255文字以内で入力してください。',
        'message.required' => '内容は必須です。',
    ];
}
}
