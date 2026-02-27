<x-layout title="Reset Password">
    <h1>パスワード再設定</h1>

    <form method="POST" action="{{ route('password.update') }}" x-data="{ password: '', password_confirmation: '' }">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <label>
            メールアドレス:
            <input type="email" name="email" value="{{ old('email', $request->email) }}" required>
        </label><br>

        <label>
            新しいパスワード:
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
        <button type="submit">パスワードを更新</button>
    </form>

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
