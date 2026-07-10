@extends('layouts.app')

@section('content')

<h1 style="font-size: 30px;"class="h3 mb-4">商品一覧</h1>
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form  class='my-3' id="search-form">
    <div class='row align-items-center justify-content-end'>
        <div class='col-3'>
            <input type='text' name='product_name' class='form-control' placeholder='商品名で検索' value="{{ request('product_name') }}">
        </div>

        <div class='col-2'>
            <input type='text' name='min_price' class='form-control' placeholder='最低価格' value="{{ request('min_price') }}">
        </div>

        <div class="col-auto text-center">
            ～
        </div>

        <div class='col-2'>
            <input type='text' name='max_price' class='form-control' placeholder='最高価格' value="{{ request('max_price') }}">
        </div>

        <div class='col-3 mt-2'>
            <button type='submit' class='btn btn-primary'>検索</button>
        </div>
    </div>
</form>

<table class="table table-bordered table-hover align-middle">
    <tr>
        <th>商品番号</th>
        <th>商品名</th>
        <th>商品説明</th>
        <th>画像</th>
        <th>料金(¥)</th>
        <th></th>
    </tr>

    <tbody id="product-list">
    @forelse ($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->description }}</td>
            <td>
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
                    <img src="{{ $imageUrl }}" width="80" alt="{{ $product->product_name }}">
                @else
                    <span class="text-muted">画像なし</span>
                @endif
            </td>
            <td>{{ $product->price }}</td>
            <td> <a href="{{ route('products.show', $product->id) }}" class="btn btn-success btn-sm">詳細</a></td>
        </tr>
        @empty
    <tr>
        <td colspan="6" class="text-center">
            該当する商品はありません
        </td>
    </tr>
   @endforelse
   </tbody>
</table>

<script src="{{ asset('js/search.js') }}"></script>

@endsection
