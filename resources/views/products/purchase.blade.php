@extends('layouts.app')

@section('content')
<div class="container">
  @if(session('error'))
  <div class="alert alert-danger">
        {{ session('error') }}
    </div>
  @endif
    <h1 style="font-size: 50px;" class="mb-5" >購入画面</h1>

    <p style="font-size: 20px;">商品名：{{ $product->product_name }}</p>
    <p style="font-size: 20px;">説明：{{ $product->description }}</p>

    <div class="d-flex align-items-center">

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
    <form action="{{ route('products.purchase.store', $product) }}" method="POST">
    @csrf

    <div class="mb-3">
        <input
            type="number"
            name="quantity"
            class="form-control w-25"
            value="1"
            min="1"
        >
    </div>

    <p style="font-size: 20px;">金額：{{ $product->price }}</p>
    <p style="font-size: 20px;">残り：{{ $product->stock }}</p>
    <p style="font-size: 20px;">会社名：{{ $product->company->company_name}}</p>

    <div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-primary">購入する</button>

    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">戻る</a>
</div>
</form>
  <script src="{{ asset('js/like.js') }}"></script>
@endsection
