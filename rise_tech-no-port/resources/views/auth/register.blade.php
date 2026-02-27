<x-layout title="Register">
    <h1>ユーザー登録</h1>

    <form method="POST" action="{{ route('register') }}" x-data="{ password: '', password_confirmation: '' }">
        @csrf
        <label>
            名前:
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label><br>

        <label>
            メール:
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label><br>

        <label>
            パスワード:
            <input type="password" name="password" x-model="password" required>
        </label><br>

        <label>
            パスワード確認:
            <input type="password" name="password_confirmation" x-model="password_confirmation" required>
        </label>
        <div x-show="password !== password_confirmation && password_confirmation.length > 0" style="color:red">
            パスワードが一致しません
        </div>
        <br>
        <button type="submit">登録</button>
    </form>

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
