@component('mail::message')
    # 面接日程のご案内

    以下の日程で面接を設定しました。

    @foreach ($schedules as $schedule)
        - **面接日:** {{ $schedule->date }}
        - **開始時間:** {{ $schedule->start_time }}
        - **終了時間:** {{ $schedule->end_time }}
        - **面談方法:** {{ implode(', ', array_map('ucfirst', $schedule->method)) }}
    @endforeach
@endcomponent
