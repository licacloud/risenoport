<div class="container" style="max-width: 800px; margin: 0 auto; text-align: center;">
    <h2>以下の日程で面接希望を送信します。<br>よろしいですか？</h2>

    @foreach ($dates as $index => $d)
        <div style="margin-bottom: 20px; text-align: left;">
            <p><strong>候補日 {{ $index + 1 }}:</strong> {{ $d['date'] }}</p>
            <p>開始時間: {{ $d['start_time'] }}</p>
            <p>終了時間: {{ $d['end_time'] }}</p>
            <p>面談方法: {{ implode(', ', $d['method']) }}</p>
        </div>
    @endforeach

    <div style="display:flex; justify-content:center; gap:20px;">
        <form action="{{ route('company.schedule_adjustment.store') }}" method="POST">
            @csrf
            @foreach ($dates as $d)
                <input type="hidden" name="dates[]" value="{{ json_encode($d) }}">
            @endforeach

            <button type="submit"
                style="background-color:#007bff;color:white;border:none;padding:10px 25px;border-radius:4px;cursor:pointer;">
                送信する
            </button>
        </form>

        <a href="{{ route('company.schedule_adjustment.index') }}"
            style="background-color:#6c757d;color:white;padding:10px 25px;border-radius:4px;text-decoration:none;">
            戻る
        </a>
    </div>
</div>
