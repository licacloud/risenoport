<h1>書類アップロード</h1>

<form action="{{ route('profile.confirm') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>履歴書</label>
    <input type="file" name="resume">
    <label>職務経歴書</label>
    <input type="file" name="job_history">
    <label>ポートフォリオ</label>
    <input type="file" name="portfolio">
    <label>備考</label>
    <textarea name="notes">{{ old('notes') }}</textarea>
    <label>ポートフォリオURL</label>
    <input type="url" name="portfolio_url" value="{{ old('portfolio_url') }}">
    <button type="submit">確認</button>
</form>
