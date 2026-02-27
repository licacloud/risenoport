<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Laravel App' }}</title>
    <script src="https://unpkg.com/alpinejs" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900 antialiased">
    <header class="p-4 bg-white shadow flex justify-between">
        <nav class="flex space-x-4">
            <a href="{{ route('index') }}" class="text-gray-700 hover:text-blue-600">Top</a>
            <a href="{{ route('works.index') }}" class="text-gray-700 hover:text-blue-600">求人一覧</a>

            <a href="{{ route('account.edit') }}" class="text-gray-700 hover:text-blue-600">アカウント設定</a>
        </nav>
        <div>
            @auth
                <a href="{{ route('mypage') }}" class="text-gray-700 hover:text-blue-600">マイページ</a>
                {{ auth()->user()->name }} |
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-blue-600">ログアウト</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-blue-600">ログイン</a>
            @endauth
        </div>
    </header>

    <main class="p-6">
        {{ $slot }}
    </main>
</body>

</html>
