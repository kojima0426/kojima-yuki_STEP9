@extends('layouts.app')

@section('content')
<div class="container">
    <h2 style="font-size: 30px;" class="mb-5">マイページ</h2>
    <a href="{{ route('mypage.users.edit') }}" class="btn btn-primary btn-sm">アカウント編集</a>

    <div class="row mt-1">
        <div class="col">
            <p>ユーザー名：{{ Auth::user()->name }}</p>
        </div>

        <div class="col">
            <p>名前：{{ Auth::user()->name_kanji }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <p>メール：{{ Auth::user()->email }}</p>
        </div>

        <div class="col">
            <p>カナ：{{ Auth::user()->name_kana }}</p>
        </div>
    </div>

   <div class="row align-items-center mb-1 mt-5">
        <div class="col fw-bold">
        <h2>＜出品商品＞</h2>
        </div>
        <div class="col text-end">
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
            新規登録
        </a>
        </div>
    </div>

    <table class="table table-bordered table-hover align-middle">
    <tr>
        <th>商品番号</th>
        <th>商品名</th>
        <th>商品説明</th>
        <th>画像</th>
        <th>料金(¥)</th>
        <th></th>
    </tr>

    @foreach ($products as $product)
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
            <td> <a href="{{ route('mypage.products.show', $product->id) }}" class="btn btn-success btn-sm">詳細</a></td>
        </tr>
    @endforeach
    </table>

    <h2 class="fw-bold mt-5"><購入した商品></h2>
    <table class="table table-hover align-middle">
    <tr>
        <th>商品名</th>
        <th>商品説明</th>
        <th>料金(¥)</th>
        <th>個数</th>
    </tr>

    @foreach ($sales as $sale)
        <tr>
            <td>{{ $sale->product->product_name }}</td>
            <td>{{ $sale->product->description }}</td>
            <td>{{ $sale->product->price }}</td>
            <td>{{ $sale->quantity }}</td>

        </tr>
    @endforeach
    </table>



@endsection
