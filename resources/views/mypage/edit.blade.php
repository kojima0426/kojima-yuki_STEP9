@extends('layouts.app')

@section('content')
<div class="container">
  <h2 style="font-size: 30px; "class="mb-1">出品商品編集</h2>
  @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
  @endif
 <form action="{{route('mypage.products.update',$product->id ) }}" method="POST" enctype="multipart/form-data">
  @method('PUT')
    @csrf

    <div class="form-group">
      <label for="product_name">商品名</label>
      <input type="text" name="product_name" id="product_name" class="form-control" value="{{ $product->product_name }}">
    </div>

    <div class="form-group">
      <label for="price">価格</label>
      <input type="text" name="price" id="price" class="form-control" value="{{ $product->price }}">
    </div>

    <div class="form-group">
      <label for="description">商品説明</label>
      <textarea name="description" id="description" class="form-control" >{{ $product->description }}</textarea>
    </div>

    <div class="form-group">
      <label for="stock">在庫数</label>
      <input type="text" name="stock" id="stock" class="form-control" value="{{ $product->stock }}">
    </div>

    <div class="form-group mt-3">
      <label for="img_path">商品画像</label>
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
          <img src="{{ $imageUrl }}" width="100" alt="{{ $product->product_name }}">
      @else
          <span class="text-muted">画像なし</span>
      @endif
      <input type="file" name="img_path" id="img_path" class="form-control mt-3">
    </div>

    <a href="{{ route('mypage.products.show', $product) }}" class="btn btn-secondary mt-3">戻る</a>
    <button class="btn btn-primary mt-3">更新</button>


  </form>


</div>

@endsection
