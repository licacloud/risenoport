<div class="container mt-5">
    <h2 class="mb-4">日程調整内容の確認</h2>

    <div class="card p-4">
        <p><strong>面接候補日：</strong>
            {{ isset($data['selected_date']) ? $data['selected_date'] : '（未選択）' }}
        </p>

        <p><strong>再調整依頼：</strong>
            {{ $data['reschedule'] ? $data['reschedule'] : '（なし）' }}
        </p>

        <p><strong>ステータス：</strong>
            @if ($data['status'] === 'decline')
                辞退
            @else
                送信
            @endif
        </p>

        <form method="POST" action="{{ route('schedule_adjustment.store') }}">
            @csrf
            <input type="hidden" name="selected_date" value="{{ $data['selected_date'] ?? '' }}">
            <input type="hidden" name="reschedule" value="{{ $data['reschedule'] ?? '' }}">
            <input type="hidden" name="status" value="{{ $data['status'] ?? '' }}">

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">送信する</button>
                <a href="{{ route('schedule_adjustment.form') }}" class="btn btn-secondary">戻る</a>
            </div>
        </form>
    </div>
</div>
