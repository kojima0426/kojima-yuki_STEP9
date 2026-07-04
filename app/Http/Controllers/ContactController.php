<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    //お問い合わせフォームを表示
    public function showForm()
    {
    return view('contact');
    }

    // お問い合わせフォームの内容を送信
    public function sendForm(ContactRequest $request)
    {
        // バリデーション済みの入力内容を取得
        $data = $request->validated();

        // 管理者へお問い合わせメールを送信
        Mail::to(env('ADMIN_EMAIL'))->send(new ContactMail($data));

        // 送信後に一覧へ戻る
        return redirect()->route('products.index')
        ->with('success', 'お問い合わせが送信されました！');
    }
}
