<?php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MyPageController;
use App\Http\Controllers\ContactController;

// 商品登録画面を表示
Route::get('/', [ProductController::class, 'index']);

//マイページを表示
Route::get('/mypage',[MyPageController::class, 'index'])->middleware('auth')->name('mypage');

Route::get('/products/create', [ProductController::class, 'create']) ->name('products.create');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// 出品商品詳細画面を表示
Route::get('/mypage/products/{product}', [ProductController::class, 'mypageShow'])
    ->name('mypage.products.show');

// 出品編集画面を表示
Route::get('/mypage/products/{product}/edit', [ProductController::class, 'edit'])
    ->name('mypage.products.edit');

//アカウント編集画面を表示
Route::get('/mypage/users/account', [MyPageController::class, 'accountEdit'])
    ->name('mypage.users.edit');

//アカウント編集を更新
Route::put('/mypage/account', [MyPageController::class, 'update'])->name('mypage.account.update');

// お問い合わせ画面を表示
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');

//お問い合わせフォーム送信
Route::post('/contact', [ContactController::class, 'sendForm'])->name('contact.send');

Route::get('/products', [ProductController::class, 'index']) ->name('products.index');

// Serve product images via controller when static access is blocked
Route::get('/products/image/{encoded}', [ProductController::class, 'image'])->name('products.image');

Route::get('/products/{product}/purchase', [ProductController::class, 'purchase'])
    ->name('products.purchase');

Route::post('/products/{product}/purchase', [ProductController::class, 'purchaseStore'])
    ->name('products.purchase.store');

Route::get('/dashboard', function () {
    return redirect()->route('products.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/products/{product}/like', [LikeController::class, 'store'])
    ->name('products.like');

Route::delete('/products/{product}/like', [LikeController::class, 'unlikeProduct'])
    ->name('products.unlike');

require __DIR__.'/auth.php';

// 商品登録画面を開く
Route::get('/products/create', [ProductController::class, 'create'])
    ->name('products.create');

// 商品を登録
Route::post('/products', [ProductController::class, 'store'])
    ->name('products.store');

//出品商品の削除機能
Route::delete('/mypage/products/{product}', [ProductController::class, 'destroy'])->name('mypage.products.destroy');
//出品商品編集更新
Route::put('/mypage/products/{product}', [ProductController::class, 'update'])->name('mypage.products.update');

//一覧画面　検索機能
Route::get('/search', [ProductController::class, 'search'])
->name('search');
