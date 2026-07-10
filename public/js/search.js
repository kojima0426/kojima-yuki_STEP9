// HTMLの読み込みが終わったら処理を開始　フォームとリスト取得
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('search-form');
    const list = document.getElementById('product-list');

      // フォームまたは商品一覧が見つからない場合は処理を終了
    if (!form || !list) return;
     // 通常のフォーム送信を止める
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        // フォームの入力値を集めて、URLの検索条件として使える形に変換
        const params = new URLSearchParams(new FormData(form));
         // 検索条件を付けて取りに行く
        fetch('/search?' + params.toString())
            .then(response => response.json())
        //一覧を書き換える
            .then(products => {
                list.innerHTML = '';   //表示されている商品一覧を空にする
                //検索結果が0の場合、処理を終了する
                if (products.length === 0) {
                    list.appendChild(makeEmptyRow());
                    return;
                }
                 // 検索結果の商品を取り出す
                products.forEach(function (p) {
                    list.appendChild(makeRow(p));
                });
            })
            // エラーが発生した時の処理
            .catch(() => {
                list.innerHTML = '';
                list.appendChild(makeEmptyRow('検索でエラーが発生しました'));
            });
    });

    // 商品1件分の<tr>を組み立てる
        function makeRow(p) {
    const tr = document.createElement('tr');

    tr.appendChild(cell(p.id));
    tr.appendChild(cell(p.product_name));
    tr.appendChild(cell(p.description));

    const imgTd = document.createElement('td');

    if (p.image_url) {
        const img = document.createElement('img');
        img.src = p.image_url;
        img.width = 80;
        imgTd.appendChild(img);
    } else {
        imgTd.textContent = '画像なし';
    }

    tr.appendChild(imgTd);

    tr.appendChild(cell(p.price));

    const linkTd = document.createElement('td');
    const a = document.createElement('a');

    a.href = p.detail_url;
    a.textContent = '詳細';
    a.className = 'btn btn-success btn-sm';

    linkTd.appendChild(a);
    tr.appendChild(linkTd);

    return tr;
    }

    function cell(text) {
    const td = document.createElement('td');
    td.textContent = (text ?? '');
    return td;
    }

    function makeEmptyRow(message) {
    const tr = document.createElement('tr');
    const td = document.createElement('td');

    td.colSpan = 6;
    td.className = 'text-center';
    td.textContent = message || '該当する商品はありません';

    tr.appendChild(td);

    return tr;
    }

});
