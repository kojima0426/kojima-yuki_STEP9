<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;

class MyPageController extends Controller
{
    public function index()
    {
    $products = Product::where('company_id', auth()->user()->company_id)->get();
    // マイページ画面を表示

   // ログインユーザーが出品した商品だけ取得
    $products = Product::where('user_id', auth()->id())
    ->orderBy('id', 'asc')
    ->get();

    // ログインユーザーが購入した履歴を取得
    $sales = Sale::where('user_id', auth()->id())
    ->orderBy('created_at', 'asc')
    ->get();
    return view('mypage.index', compact('products', 'sales'));
    }

     public function accountEdit()
    {
    $user = auth()->user();
    return view('mypage.account_edit', compact('user'));
    }

     //アカウント情報を更新
    public function update(Request $request)
    {
        $request->validate([
        'name'=> 'required',
        'email' => 'required|email',
        'name_kanji'=> 'required',
        'name_kana'=> 'required',
        ]);

        $user = auth()->user();

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'name_kanji' => $request->name_kanji,
            'name_kana' => $request->name_kana,
         ]);

         return redirect()->route('mypage');
    }
}
