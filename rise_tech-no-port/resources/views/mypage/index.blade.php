<x-layout title="MyPage">
    <h1 class="text-2xl font-bold mb-4">マイページ</h1>

    <p>ようこそ、 <span class="font-semibold">{{ auth()->user()->name }}</span> さん！</p>

    <div x-data="{ showMessage: true }" x-show="showMessage" class="mt-4 p-4 bg-green-100 border border-green-300 rounded">
        ログインに成功しました。
        <button @click="showMessage = false" class="ml-4 text-green-700">閉じる</button>
    </div>

    <div class="mt-6">
        <h2 class="text-xl font-semibold mb-2">メニュー</h2>
        <ul class="list-disc list-inside mb-8">
            <li><a href="{{ route('profile.edit') }}" class="text-blue-600 hover:underline">履歴書作成</a></li>
            <li><a href="{{ route('profile.preview') }}" class="text-blue-600 hover:underline">履歴書プレビュー</a></li>
            <li><a href="{{ route('profile.download') }}" class="text-blue-600 hover:underline">履歴書ダウンロード</a></li>
            <li><a href="{{ route('work_history.edit') }}" class="text-blue-600 hover:underline">職務経歴書作成</a></li>
            <li><a href="{{ route('work_history.preview') }}" class="text-blue-600 hover:underline">職務経歴書プレビュー</a></li>
            <li><a href="{{ route('work_history.download') }}" class="text-blue-600 hover:underline">職務経歴書ダウンロード</a>
            </li>
            <li><a href="{{ route('profile.file') }}" class="text-blue-600 hover:underline">書類のアップロード</a></li>
        </ul>

        <h2 class="text-xl font-semibold mb-2">選考進捗状況一覧</h2>
        <div class="text-xl font-semibold mb-2">内定先企業</div>
        <li><a href="{{ route('acceptance.form') }}" class="text-blue-600 hover:underline">詳細を表示</a></li>
        <div class="text-xl font-semibold mb-2">面接日程調整中</div>
        <li><a href="{{ route('schedule_adjustment.form') }}" class="text-blue-600 hover:underline">日程調整をする</a></li>
        @if ($offeredApplications->isNotEmpty())
            <h3 class="text-lg font-semibold mb-2">内定通知</h3>
            <table class="min-w-full bg-white border">
                <thead>
                    <tr>
                        <th class="px-4 py-2 border">求人タイトル</th>
                        <th class="px-4 py-2 border">会社名</th>
                        <th class="px-4 py-2 border">内定日</th>
                        <th class="px-4 py-2 border">操作</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($offeredApplications as $application)
                        <tr>
                            <td class="border px-4 py-2">{{ $application->applicable->title }}</td>
                            <td class="border px-4 py-2">{{ $application->applicable->company->name ?? '-' }}</td>
                            <td class="border px-4 py-2">
                                {{ $application->selection->result_confirmed_at }}
                            </td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('applications.show', $application) }}"
                                    class="text-blue-600 hover:underline">詳細</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        @if ($scheduleAdjustmentApplications->isNotEmpty())
            <h3 class="text-lg font-semibold my-4">日程調整中</h3>
            <table class="min-w-full bg-white border mb-6">
                <thead>
                    <tr>
                        <th class="px-4 py-2 border">求人タイトル</th>
                        <th class="px-4 py-2 border">会社名</th>
                        <th class="px-4 py-2 border">面接予定日</th>
                        <th class="px-4 py-2 border">操作</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scheduleAdjustmentApplications as $application)
                        <tr>
                            <td class="border px-4 py-2">{{ $application->applicable->title }}</td>
                            <td class="border px-4 py-2">{{ $application->applicable->company->name ?? '-' }}</td>
                            <td class="border px-4 py-2">
                                {{ $application->selection->scheduled_interview_at }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('applications.show', $application) }}"
                                    class="text-blue-600 hover:underline">詳細</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        @if ($awaitingApplications->isNotEmpty())
            <h3 class="text-lg font-semibold my-4">選考結果待ち</h3>
            <table class="min-w-full bg-white border mb-6">
                <thead>
                    <tr>
                        <th class="px-4 py-2 border">求人タイトル</th>
                        <th class="px-4 py-2 border">会社名</th>
                        <th class="px-4 py-2 border">状況</th>
                        <th class="px-4 py-2 border">操作</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($awaitingApplications as $application)
                        <tr>
                            <td class="border px-4 py-2">{{ $application->applicable?->title }}</td>
                            <td class="border px-4 py-2">{{ $application->applicable->company->name ?? '-' }}</td>
                            <td class="border px-4 py-2">{{ $application->selection->status->label() }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('applications.show', $application) }}"
                                    class="text-blue-600 hover:underline">詳細</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-layout>
