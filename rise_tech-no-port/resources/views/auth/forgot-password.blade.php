<x-layout title="Forgot Password">
    <h1>パスワードリセット</h1>

    <p>メールアドレスを入力するとリセットリンクを送信します。</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label>
            メールアドレス:
            <input type="email" name="email" required>
        </label><br><br>
        <button type="submit">リセットリンクを送信</button>
    </form>

    @if (session('status'))
        <p style="color:green">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div class="text-red-600 mt-2">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</x-layout>
