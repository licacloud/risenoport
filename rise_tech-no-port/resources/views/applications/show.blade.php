<x-layout title="応募詳細">
    <h1 class="text-2xl font-bold mb-6">応募詳細</h1>
    <div class="mb-4">
        <div class="font-bold">求人タイトル:</div>
        <div>{{ $application->applicable?->title }}</div>
    </div>
    <div class="mb-4">
        <div class="font-bold">会社名:</div>
        <div>{{ $application->applicable->company->name ?? '-' }}</div>
    </div>
    <div class="mb-4">
        <div class="font-bold">応募日:</div>
        <div>{{ $application->created_at->format('Y-m-d') }}</div>
    </div>
    <div class="mb-4">
        <div class="font-bold">選考履歴:</div>
        <ul class="list-disc ml-6">
            @foreach ($application->selections->sortBy('created_at') as $selection)
                <li>
                    {{ $selection->status->label() }}
                    @if ($selection->result)
                        ：{{ $selection->result->label() }}

                        @if ($selection->result_confirmed_at)
                            ：{{ $selection->result_confirmed_at }}
                        @endif
                    @else
                        @if ($selection->interviewed_at)
                            ：面接日時 ：{{ $selection->interviewed_at }}
                        @endif
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
    @if ($application->selection->scheduled_interview_at && !$application->selection->interviewed_at)
        <div class="mb-4">
            <div class="font-bold">面接予定日時:</div>
            <div>{{ $application->selection->scheduled_interview_at }}</div>
        </div>
        <form method="POST" action="{{ route('applications.confirmInterview', $application) }}" class="mt-4">
            @csrf
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">面接日時を確定する</button>
        </form>
    @endif
    <a href="{{ route('mypage') }}" class="inline-block mt-6 text-blue-600 hover:underline">一覧に戻る</a>
</x-layout>
