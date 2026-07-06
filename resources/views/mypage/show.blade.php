@extends('layouts.app')

@section('content')
<div class="container">
    <h1 style="font-size: 50px;" class="mb-5" >出品商品詳細</h1>

    <p style="font-size: 20px;">商品名：{{ $product->product_name }}</p>
    <p style="font-size: 20px;">説明：{{ $product->description }}</p>
    <!-- 画像ラベルと商品画像を縦中央に揃える -->
    <div class="d-flex align-items-center">
    <p style="font-size: 20px;"class="mb-0 me-3">画像：</p>
        @php
            $imagePath = $product->img_path;
            $imageUrl = null;
            if (!empty($imagePath)) {
                if (str_starts_with($imagePath, 'http')) {
                    $imageUrl = $imagePath;
                } elseif (file_exists(public_path(ltrim($imagePath, '/')))) {
                    $imageUrl = asset(ltrim($imagePath, '/'));
                } else {
                    $imageUrl = route('products.image', base64_encode($imagePath));
                }
            }
        @endphp
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" width="1000" alt="{{ $product->product_name }}">
        @else
            <span class="text-muted">画像なし</span>
        @endif
    </div>
    <p style="font-size: 20px;"  class="mt-3">金額：￥{{ $product->price }}</p>
  </div>
    <div class="d-flex gap-2 mt-3">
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
