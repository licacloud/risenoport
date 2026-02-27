<x-layout title="Account Updated">
    <h1>アカウント変更完了</h1>

    @if ($emailChanged ?? false)
        <p>新しいメールアドレス: {{ $newEmail }}</p>
    @endif

    <p>パスワードは安全のため表示されません。</p>

    <a href="{{ route('mypage') }}">マイページへ</a>
</x-layout>
