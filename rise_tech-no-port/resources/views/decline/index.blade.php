<h1>辞退</h1>

@if (session('success'))
    <div class="message" style="color: green; font-weight: bold; margin: 20px 0;">
        {{ session('success') }}
    </div>
@endif

@if (isset($decline) && $decline->status === 'declined')
    <div class="message" style="color: green; font-weight: bold; margin: 20px 0;">
        辞退しました。
        @if ($decline->message)
            <p>メッセージ: {{ $decline->message }}</p>
        @endif
    </div>
@else
    <form action="{{ route('decline.confirm') }}" method="POST">
        @csrf

        <label>
            <input type="radio" name="reason" value="就職先が決定した" required>
            就職先が決定した
        </label><br>
        <label>
            <input type="radio" name="reason" value="転職活動を休止・終了する">
            転職活動を休止・終了する
        </label><br>
        <label>
            <input type="radio" name="reason" value="その他">
            その他
        </label><br>

        <textarea name="message" placeholder="もしよろしければ、辞退理由の詳細をご記入ください。" rows="4" cols="50"></textarea><br>

        <button type="submit" class="btn btn-danger">辞退する</button>
    </form>
@endif
