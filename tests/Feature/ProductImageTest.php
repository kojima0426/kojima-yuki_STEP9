<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('product images are served from storage and updated images are persisted', function () {
    Storage::fake('public');

    $user = User::factory()->create([
        'company_id' => 1,
    ]);

    $product = Product::create([
        'user_id' => $user->id,
        'company_id' => $user->company_id,
        'product_name' => 'テスト商品',
        'price' => 1000,
        'description' => '説明',
        'stock' => 5,
        'img_path' => 'products/old.jpg',
    ]);

    $response = $this->actingAs($user)->get(route('products.index'));
    $response->assertSee('storage/products/old.jpg');

    $image = UploadedFile::fake()->image('new-product.jpg');

    $response = $this->actingAs($user)->put(route('mypage.products.update', $product), [
        'product_name' => '更新後の商品',
        'price' => 1200,
        'description' => '更新後の説明',
        'stock' => 3,
        'img_path' => $image,
    ]);

    $response->assertRedirect(route('mypage'));
    $product->refresh();

    $this->assertNotSame('products/old.jpg', $product->img_path);
    $this->assertStringStartsWith('products/', $product->img_path);
});
