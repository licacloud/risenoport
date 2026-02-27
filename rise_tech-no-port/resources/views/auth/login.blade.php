<x-layout title="Login">
    <h1>ログイン</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>
            メール:
            <input type="email" name="email" required>
        </label><br>

        <label>
            パスワード:
            <input type="password" name="password" required>
        </label><br>

        <button type="submit">ログイン</button>
    </form>

    <div class="mt-4">
        <a href="{{ route('password.request') }}" class="text-blue-600 hover:text-blue-800">
            パスワードを忘れた方はこちら
        </a>
    </div>

    @if ($errors->any())
        <div class="mt-2 text-red-600">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</x-layout>
