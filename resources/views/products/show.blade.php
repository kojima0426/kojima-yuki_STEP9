@extends('layouts.app')

@section('content')
<div class="container">
    <h1 style="font-size: 50px;" class="mb-5" >商品詳細</h1>

    <p style="font-size: 20px;">商品名：{{ $product->product_name }}</p>
    <p style="font-size: 20px;">説明：{{ $product->description }}</p>

    <div class="d-flex align-items-center">
    <p class="mb-0 me-3" style="font-size: 20px;">画像：</p>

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
    <p style="font-size: 20px;">金額：{{ $product->price }}</p>
    <p style="font-size: 20px;">会社名：{{ $product->company?->company_name}}</p>


    <div class="mb-3">
    <button id="like-btn" class="border-0 bg-transparent"
        data-product-id="{{ $product->id }}"
        @if($product->likedBy(Auth::user())) style="color: red;" @endif>
        <i class="fas fa-heart"></i>
    </button>

    <span id="like-count">{{ $product->likes()->count() }}</span>
</div>
    <a href="{{ route('products.purchase', $product) }}" class="btn btn-primary">
    カートに追加する</a>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">戻る</a>
</div>
<script src="{{ asset('js/like.js') }}"></script>
@endsection
