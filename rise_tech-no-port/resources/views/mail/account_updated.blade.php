<x-layout title="Account Updated">
    <p>{{ $user->name }} さん、</p>

    <p>アカウント情報が更新されました。</p>

    @if ($newEmail)
        <p>新しいメールアドレス: {{ $newEmail }}</p>
    @endif

    <p>パスワードは安全のため表示されません。</p>

    <p>もし心当たりのない変更があれば、すぐにサポートまでご連絡ください。</p>
</x-layout>
