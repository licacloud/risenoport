@component('mail::message')
    # 面接希望日送信完了メール

    {{ auth()->user()->name }} 様

    @if ($adjustment->status === 'decline')
        面接を**辞退**されました。
    @else
        面接希望日を送信しました。

        @if ($adjustment->selected_date)
            **希望日：**
            {{ $adjustment->selected_date }}
        @endif

        @if ($adjustment->reschedule)
            **再調整依頼：**
            {{ $adjustment->reschedule }}
        @endif
    @endif

    企業からの確認連絡をお待ちください。


@endcomponent
