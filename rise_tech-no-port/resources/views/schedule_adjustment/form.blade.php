<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>日程調整</title>
</head>

<body>
    <h1>日程調整</h1>

    @if (session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('schedule_adjustment.confirm') }}">
        @csrf

        <fieldset>
            <legend>面接候補日</legend>
            <label>
                <input type="radio" name="selected_date" value="2025/10/01 14:00〜15:00">
                2025/10/01 14:00〜15:00
            </label><br>
            <label>
                <input type="radio" name="selected_date" value="2025/10/02 14:00〜15:00">
                2025/10/02 14:00〜15:00
            </label><br>
            <label>
                <input type="radio" name="selected_date" value="2025/10/03 14:00〜15:00">
                2025/10/03 14:00〜15:00
            </label><br>
        </fieldset>

        <label for="reschedule">再調整依頼:</label><br>
        <input type="text" name="reschedule" placeholder="2025/10/15 10:00〜12:00"><br><br>

        <label>
            <input type="radio" name="status" value="decline"> 辞退
        </label>
        <label>
            <input type="radio" name="status" value="submit" checked> 送信
        </label><br><br>

        <button type="submit">送信する</button>
    </form>
</body>

</html>
