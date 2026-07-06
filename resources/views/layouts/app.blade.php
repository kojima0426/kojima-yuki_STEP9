<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Cytech EC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header class="py-3 mb-4" style="border-top: 3px solid #b9e3ea;">
        <div class="container d-flex justify-content-between align-items-center">
            <h2>Cytech EC</h2>

            <nav class="d-flex align-items-center gap-3">
                <a href="{{ route('products.index') }}" class="text-decoration-none text-primary">Home</a>
                <a href="{{ route('mypage') }}" class="text-decoration-none text-primary">マイページ</a>
                <span>@auth
                 <span>ログインユーザー：{{ Auth::user()->name }}</span>
                @endauth</span>

                 <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

                <a type="submit" class="btn btn-danger btn-sm" href="{{ route('logout') }}"onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                 ログアウト</a>
            </nav>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="border-top text-center py-4 mt-5">
        <a href="{{ route('contact.form') }}" class="btn btn-primary btn-sm mb-2">お問い合わせ</a>
        <div>
            <a href="{{ route('products.index') }}" class="me-2 text-primary">Home</a>
            <a href="{{ route('mypage') }}" class=text-primary>マイページ</a>
        </div>
        <p class="mt-3 mb-0">&copy; 2024 Company, Inc</p>
    </footer>
</body>
</html>
