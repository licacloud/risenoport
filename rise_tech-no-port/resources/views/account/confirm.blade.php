<x-layout title="Account Confirmation">
    <h1>アカウント変更確認</h1>

    <p>新しいメールアドレス: {{ $data['new_email'] }}</p>
    <p>新しいパスワード: ******</p>

    <form action="{{ route('account.update') }}" method="POST">
        @csrf
        <input type="hidden" name="new_email" value="{{ $data['new_email'] }}">
        <input type="hidden" name="new_password" value="{{ $data['new_password'] }}">
        <button type="submit">確定</button>
    </form>

    <form action="{{ route('account.edit') }}" method="GET" style="margin-top:10px;">
        <button type="submit">キャンセル</button>
    </form>
</x-layout>
