@extends('layouts.app')

@section('content')

<h1 style="font-size: 30px;"class="h3 mb-4">商品一覧</h1>
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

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
            <td> <img src="{{ asset($product->img_path) }}" width="80"></td>
            <td>{{ $product->price }}</td>
            <td> <a href="{{ route('products.show', $product->id) }}" class="btn btn-success btn-sm">詳細</a></td>
        </tr>
    @endforeach
</table>

@endsection
