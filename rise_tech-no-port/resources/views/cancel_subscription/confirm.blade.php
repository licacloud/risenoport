<form action="{{ route('cancel_subscription.store') }}" method="POST"
    onsubmit="return confirm('退会すると登録情報・応募情報は削除されます。\n本当に退会しますか？');">
    @csrf
    <input type="hidden" name="reason" value="{{ $reason }}">
    <input type="hidden" name="message" value="{{ $message }}">

    <p>退会理由：{{ $reason }}</p>
    <p>詳細：{{ $message ?? 'なし' }}</p>

    <button type="submit" class="btn btn-danger">退会する</button>
</form>
