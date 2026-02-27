<form action="{{ route('cancel_subscription.confirm') }}" method="POST">
    @csrf

    <label><input type="radio" name="reason" value="就職先が決定した" required> 就職先が決定した</label><br>
    <label><input type="radio" name="reason" value="転職活動を休止・終了する"> 転職活動を休止・終了する</label><br>
    <label><input type="radio" name="reason" value="他社サービスを利用する"> 他社サービスを利用する</label><br>
    <label><input type="radio" name="reason" value="求人が探しにくい"> 求人が探しにくい</label><br>
    <label><input type="radio" name="reason" value="サイト／アプリが使いづらい"> サイト／アプリが使いづらい</label><br>
    <label><input type="radio" name="reason" value="その他"> その他</label><br>

    <textarea name="message" placeholder="もしよろしければ、退会理由の詳細をご記入ください。" rows="4" cols="50"></textarea><br>

    <button type="submit" class="btn btn-danger">退会する</button>
</form>
