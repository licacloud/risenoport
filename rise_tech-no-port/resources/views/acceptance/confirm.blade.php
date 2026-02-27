<style>
    .title {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .btn {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: bold;
        font-size: 13px;
        text-decoration: none;
        text-align: center;
        display: inline-block;
        color: white;
        min-width: 100px;
        /* optional: keeps buttons even */
    }

    .btn-accept {
        background-color: #007bff;
    }

    .btn-decline {
        background-color: #d9534f;
    }

    .button-group {
        display: flex;
        justify-content: center;
        /* center horizontally */
        gap: 10px;
        /* 10px spacing between buttons */
        margin-top: 20px;
    }
</style>

<form action="{{ route('acceptance.store') }}" method="POST">
    @csrf
    <p class="title">内定を承諾確認。</p>

    <div class="button-group">
        <a href="{{ route('acceptance.form') }}" class="btn btn-decline">戻る</a>
        <button type="submit" class="btn btn-accept">承諾する</button>
    </div>
</form>
