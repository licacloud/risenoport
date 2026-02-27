<x-layout title="Verify Email">
    <h1>メールアドレス確認</h1>

    <p>登録時に送信したメール内のリンクをクリックしてください。まだ確認されていない場合、下のボタンで確認メールを再送信できます。</p>

    @if (session('status') == 'verification-link-sent')
        <div style="color:green">
            確認メールを再送信しました。メールをチェックしてください。
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">確認メールを再送信</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf
        <button type="submit">ログアウト</button>
    </form>
</x-layout>
