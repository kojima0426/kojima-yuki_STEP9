@extends('layouts.app')

@section('content')
<div class="container">
    <h1 style="font-size: 80px;" class="mb-5" >出品商品詳細</h1>

    <p style="font-size: 20px;">商品名：{{ $product->product_name }}</p>
    <p style="font-size: 20px;">説明：{{ $product->description }}</p>
    <p>画像：<img src="{{ asset($product->img_path) }}" width="100"></p>
    <p>金額：{{ $product->price }}</p>
  </div>
    <div class="d-flex gap-2">
    <a href="{{ route('mypage.products.edit', $product) }}" class="btn btn-primary btn-sm">
        編集
    </a>

    <form action="{{ route('mypage.products.destroy', $product->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('削除しますか？');">
            削除する
        </button>
    </form>

    <a href="{{ route('mypage') }}" class="btn btn-secondary btn-sm">
        戻る
    </a>
    </div>
</div>
<script src="{{ asset('js/like.js') }}"></script>
@endsection
