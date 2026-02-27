<form action="{{ route('decline.store') }}" method="POST" onsubmit="return confirm('本当に内定を辞退しますか？');">
    @csrf
    <input type="hidden" name="reason" value="{{ $reason }}">
    <input type="hidden" name="message" value="{{ $message }}">

    <p>辞退理由：{{ $reason }}</p>
    <p>詳細：{{ $message ?? 'なし' }}</p>

    <button type="submit" class="btn btn-danger">辞退する</button>
</form>
