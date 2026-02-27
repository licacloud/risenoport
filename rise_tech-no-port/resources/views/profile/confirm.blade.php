<h1>書類アップロード確認</h1>

<ul>
    @foreach ($files as $type => $file)
        <li>
            {{ ucfirst($type) }}: {{ $file['original_name'] }} ({{ number_format($file['size'] / 1024) }} KB)
        </li>
    @endforeach
</ul>

<p>備考: {{ $notes }}</p>
<p>ポートフォリオURL: {{ $portfolio_url }}</p>

<form action="{{ route('profile.upload') }}" method="POST">
    @csrf
    <button type="submit">アップロード</button>
</form>
