{{-- 商品登録画面 --}}
@extends('layouts.app')

@section('content')
<div class="container">
  <h2 style="font-size: 30px; "class="mb-1">アカウント情報編集</h2>
<form action="{{route('mypage.account.update') }}" method="POST" enctype="multipart/form-data">
  @method('PUT')
    @csrf

    <div class="form-group">
      <label for="name">ユーザ名</label>
      <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}">
    </div>

    <div class="form-group">
      <label for="email">Eメール</label>
      <input type="text" name="email" id="email" class="form-control" value="{{ $user->email }}">
    </div>

    <div class="form-group">
      <label for="name_kanji">名前</label>
       <input type="text" name="name_kanji" id="name_kanji" class="form-control" value="{{ $user->name_kanji }}">
    </div>

    <div class="form-group">
      <label for="name_kana">カナ</label>
      <input type="text" name="name_kana" id="name_kana" class="form-control" value="{{ $user->name_kana }}">
    </div>

    <a href="{{ route('mypage') }}" class="btn btn-secondary mt-3">戻る</a>
    <button class="btn btn-primary mt-3">更新</button>


  </form>


</div>

@endsection
