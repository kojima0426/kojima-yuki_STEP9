<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Sale;

class ProductController extends Controller
{
    public function index()
{
 // 自分以外の商品を商品番号の昇順で取得
 $products = Product::where('user_id', '!=', auth()->id())
    ->orderBy('id', 'asc')
    ->get();

    return view('products.index', compact('products'));
}

public function show($id)
{
    $product = Product::find($id);

    return view('products.show', compact('product'));
}

 public function purchase(Product $product)
    {
    return view('products.purchase', compact('product'));
    }

    public function purchaseStore(Request $request, Product $product)
    {

    if ($product->stock <= 0) {
        return redirect()->back()->with('error', '在庫がありません。');
    }


    $quantity = $request->quantity;
    if ($quantity > $product->stock) {
    return redirect()->back()->with('error', '在庫が足りません。');
}

    $product->stock -= $quantity;
    $product->save();

    Sale::create([
        'product_id' => $product->id,
        'user_id' => auth()->id(),
        'quantity' => $quantity,
        'total_price' => $product->price * $quantity,
    ]);

    return redirect()->route('products.index');
    }

    // 商品登録画面を表示
    public function create()
    {
    return view('products.create');
    }

    // 商品を登録
    public function store(Request $request)
    {
      $request->validate([
        'product_name'=> 'required',
        'price' => 'required|integer',
        'description' => 'required|max:255',
        'stock' => 'required|integer',
        'img_path' => 'required|image',
        ],
        [
        'product_name.required' => '商品名は必須です。',
        'price.required' => '価格は必須です。',
        'price.integer' => '価格は数字で入力してください。',
        'description.required' => '商品説明は必須です。',
        'description.max' => '商品説明は255文字以内で入力してください。',
        'stock.required' => '在庫数は必須です。',
        'stock.integer' => '在庫数は数字で入力してください。',
        'img_path.required' => '商品画像は必須です。',
        'img_path.image' => '画像ファイルを選択してください。',
        ]);

        // 商品画像を保存
        $imgPath = $request->file('img_path')->store('products', 'public');

    Product::create([
        'user_id' => auth()->id(),
        'company_id' => auth()->user()->company_id,
        'product_name' => $request->product_name,
        'price' => $request->price,
        'description' => $request->description,
        'stock' => $request->stock,
        'img_path' => $imgPath,
    ]);

    // 商品一覧画面へ戻る
    return redirect()->route('mypage');
    }

    // 出品商品詳細画面を表示
    public function mypageShow(Product $product)
    {
    return view('mypage.show', compact('product'));
    }

    // 出品商品を削除
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('mypage');
    }

    //出品商品編集画面を表示
    public function edit(Product $product)
    {
    return view('mypage.edit', compact('product'));
    }

    // 出品商品を更新
    public function update(Request $request, Product $product)
    {
        $request->validate([
        'product_name'=> 'required',
        'price' => 'required|integer',
        'description' => 'required|max:255',
        'stock' => 'required|integer',
        'img_path' => 'image',
        ],
        [
        'product_name.required' => '商品名は必須です。',
        'price.required' => '価格は必須です。',
        'price.integer' => '価格は数字で入力してください。',
        'description.required' => '商品説明は必須です。',
        'description.max' => '商品説明は255文字以内で入力してください。',
        'stock.required' => '在庫数は必須です。',
        'stock.integer' => '在庫数は数字で入力してください。',
        'img_path.image' => '画像ファイルを選択してください。',
        ]);

        $data = [
            'product_name' => $request->product_name,
            'price' => $request->price,
            'description' => $request->description,
            'stock' => $request->stock,
        ];

        if ($request->hasFile('img_path')) {
            $data['img_path'] = $request->file('img_path')->store('products', 'public');
        }

        $product->update($data);

         return redirect()->route('mypage.products.show', $product);
    }

    // Serve product images through Laravel when the web server blocks direct access
    public function image($encodedPath)
    {
        $path = base64_decode($encodedPath);
        $full = storage_path('app/public/' . ltrim($path, '/'));

        if (!file_exists($full)) {
            abort(404);
        }

        return response()->file($full);
    }

    //　検索機能
    public function search(Request $request)
    {
        $query=Product::query();
        $query->where('user_id', '!=', auth()->id());
        //　商品名の入力欄に入力された値を変数に代入
        $nameSearch=$request->input('product_name');

        // 最低価格の入力欄に入力された値を変数に代入
        $minPrice = $request->input('min_price');
        // 最高価格の入力欄に入力された値を変数に代入
        $maxPrice = $request->input('max_price');

         //検索する商品名が入力された場合
        if($request->filled('product_name')) {
         $query->where('product_name','like','%'. $nameSearch.'%');
        }

        //検索する最低価格が入力された場合
        if($request->filled('min_price')) {
         $query->where('price', '>=', $minPrice);
        }
        //検索する最高価格が入力された場合
        if($request->filled('max_price')) {
         $query->where('price', '<=', $maxPrice);
        }

        $products= $query->get();
        return response()->json($products);;
    }



}
