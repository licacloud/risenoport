<x-layout title="Account">
    <h1>アカウント設定</h1>

    <form action="{{ route('account.confirm') }}" method="POST">
        @csrf

        <label>現在のメールアドレス</label>
        <input type="email" name="current_email" value="{{ old('current_email', $user->email) }}" readonly>

        <label>新しいメールアドレス</label>
        <input type="email" name="new_email" value="{{ old('new_email') }}">

        <label>新しいパスワード</label>
        <input type="password" name="new_password">

        <label>新しいパスワード（確認）</label>
        <input type="password" name="new_password_confirmation">

        <button type="submit">変更</button>
    </form>
    <a href="{{ route('subscription.cancel') }}" class="text-blue-600 hover:underline">退会</a>
</x-layout>
