@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 800px;">
    <h2 style="font-size: 50px;" class="mb-5">お問い合わせフォーム</h2>

      <form action="{{ route('contact.send') }}" method="POST">
    @csrf

    <div class="mt-3">
      <label for="name">名前</label>
      <input type="text" name="name" id="name" class="form-control">
    </div>

    <div> <label for="email">メールアドレス</label>
      <input type="text" name="email" id="email" class="form-control">
    </div>

    <div>
      <label for="message" >お問い合わせ内容</label>
      <textarea name="message" id="message" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-primary btn-sm mt-3">送信</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm mt-3"> 戻る</a>
</div>
@endsection
