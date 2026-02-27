求人に応募しました。<br>
<br>
応募者情報<br>
名前: {{ $user->name }}<br>
<br>
求人情報<br>
求人タイトル: {{ $work->title }}<br>
会社名: {{ $work->company->name ?? '－' }}<br>
