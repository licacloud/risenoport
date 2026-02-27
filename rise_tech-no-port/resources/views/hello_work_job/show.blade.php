<x-layout title="{{ $job->title }}">
    <div class="max-w-4xl mx-auto">
        <!-- 戻るボタン -->
        <div class="mb-4">
            <a href="{{ route('works.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                求人一覧に戻る
            </a>
        </div>

        <!-- 求人詳細 -->
        <div class="bg-white rounded-lg shadow">
            <!-- ヘッダー -->
            <div class="p-6 border-b">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $job->title }}</h1>

                <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                    @if ($job->company)
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-6a1 1 0 00-1-1H9a1 1 0 00-1 1v6a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            {{ $job->company->name }}
                        </span>
                    @endif

                    @if ($job->employment_type)
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $job->employment_type }}
                        </span>
                    @endif

                    @if ($job->is_remote)
                        <span class="flex items-center text-green-600">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 4a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1V8zm8 0a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1V8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            在宅勤務可
                        </span>
                    @endif
                </div>
            </div>

            <!-- 基本情報 -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- 勤務地 -->
                    @if ($job->address || $job->station)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">勤務地</h3>
                            <div class="space-y-1">
                                @if ($job->address)
                                    <p class="text-gray-700">{{ $job->address }}</p>
                                @endif
                                @if ($job->station)
                                    <p class="text-gray-600">最寄り駅: {{ $job->station }}</p>
                                @endif
                                @if ($job->workspace_remark)
                                    <p class="text-sm text-gray-600">{{ $job->workspace_remark }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 給与 -->
                    @if ($job->salary_min || $job->salary_max || $job->base_salary)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">給与</h3>
                            <div class="space-y-1">
                                @if ($job->salary_min && $job->salary_max)
                                    <p class="text-gray-700 font-medium">
                                        ¥{{ number_format($job->salary_min) }}〜¥{{ number_format($job->salary_max) }}
                                    </p>
                                @elseif ($job->salary_min)
                                    <p class="text-gray-700 font-medium">¥{{ number_format($job->salary_min) }}〜</p>
                                @elseif ($job->salary_max)
                                    <p class="text-gray-700 font-medium">〜¥{{ number_format($job->salary_max) }}</p>
                                @endif
                                @if ($job->base_salary)
                                    <p class="text-gray-700">基本給: {{ $job->base_salary }}</p>
                                @endif
                                @if ($job->annual_salary_display)
                                    <p class="text-blue-600 font-medium">想定年収: {{ $job->annual_salary_display }}</p>
                                @endif
                                @if ($job->base_salary_remarks)
                                    <p class="text-sm text-gray-600">{{ $job->base_salary_remarks }}</p>
                                @endif
                                @if ($job->pay_raise)
                                    <p class="text-sm text-gray-600">昇給: {{ $job->pay_raise }}</p>
                                @endif
                                @if ($job->bonus)
                                    <p class="text-sm text-gray-600">賞与: {{ $job->bonus }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 勤務時間 -->
                    @if ($job->worktime1 || $job->worktime2 || $job->worktime3)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">勤務時間</h3>
                            <div class="space-y-1">
                                @if ($job->worktime1)
                                    <p class="text-gray-700">{{ $job->worktime1 }}</p>
                                @endif
                                @if ($job->worktime2)
                                    <p class="text-gray-700">{{ $job->worktime2 }}</p>
                                @endif
                                @if ($job->worktime3)
                                    <p class="text-gray-700">{{ $job->worktime3 }}</p>
                                @endif
                                @if ($job->worktime_remarks)
                                    <p class="text-sm text-gray-600">{{ $job->worktime_remarks }}</p>
                                @endif
                                @if ($job->number_of_working_days)
                                    <p class="text-sm text-gray-600">平均勤務日数: {{ $job->number_of_working_days }}日</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 休日・休暇 -->
                    @if ($job->holiday || $job->annual_leave)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">休日・休暇</h3>
                            <div class="space-y-1">
                                @if ($job->holiday)
                                    <p class="text-gray-700">休日: {{ $job->holiday }}</p>
                                @endif
                                @if ($job->annual_leave)
                                    <p class="text-gray-700">年間休日: {{ $job->annual_leave }}</p>
                                @endif
                                @if ($job->leave)
                                    <p class="text-gray-700">休暇: {{ $job->leave }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <!-- 仕事内容 -->
                @if ($job->description)
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">仕事内容</h3>
                        <div class="prose max-w-none">
                            {!! nl2br(e($job->description)) !!}
                        </div>
                    </div>
                @endif

                <!-- 必要な経験・スキル -->
                @if ($job->required_experience || $job->required_pc_skill)
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">必要な経験・スキル</h3>
                        <div class="space-y-4">
                            @if ($job->required_experience)
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-1">必要な経験等</h4>
                                    <div class="prose max-w-none text-sm">
                                        {!! nl2br(e($job->required_experience)) !!}
                                    </div>
                                </div>
                            @endif
                            @if ($job->required_pc_skill)
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-1">必要なPCスキル</h4>
                                    <div class="prose max-w-none text-sm">
                                        {!! nl2br(e($job->required_pc_skill)) !!}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- 雇用条件 -->
                @if ($job->contract_period || $job->trial_period || $job->transfer_range)
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">雇用条件</h3>
                        <div class="space-y-2">
                            @if ($job->contract_period)
                                <p class="text-gray-700"><span class="font-medium">雇用期間:</span>
                                    {{ $job->contract_period }}</p>
                            @endif
                            @if ($job->trial_period)
                                <p class="text-gray-700"><span class="font-medium">試用期間:</span>
                                    {{ $job->trial_period }}</p>
                            @endif
                            @if ($job->transfer_range)
                                <p class="text-gray-700"><span class="font-medium">転勤範囲:</span>
                                    {{ $job->transfer_range }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- その他手当・福利厚生 -->
                @if (
                    $job->allowance1 ||
                        $job->allowance2 ||
                        $job->allowance3 ||
                        $job->allowance4 ||
                        $job->commuting_allowance ||
                        $job->insurance_coverage)
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">その他手当・福利厚生</h3>
                        <div class="space-y-2">
                            @if ($job->allowance1)
                                <p class="text-gray-700">{{ $job->allowance1 }}</p>
                            @endif
                            @if ($job->allowance2)
                                <p class="text-gray-700">{{ $job->allowance2 }}</p>
                            @endif
                            @if ($job->allowance3)
                                <p class="text-gray-700">{{ $job->allowance3 }}</p>
                            @endif
                            @if ($job->allowance4)
                                <p class="text-gray-700">{{ $job->allowance4 }}</p>
                            @endif
                            @if ($job->commuting_allowance)
                                <p class="text-gray-700">通勤手当: {{ $job->commuting_allowance }}</p>
                            @endif
                            @if ($job->insurance_coverage)
                                <p class="text-gray-700">加入保険: {{ $job->insurance_coverage }}</p>
                            @endif
                            @if ($job->allowance_remarks)
                                <p class="text-sm text-gray-600">{{ $job->allowance_remarks }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- 会社情報 -->
                @if ($job->company)
                    <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">会社情報</h3>
                        <div class="space-y-2">
                            <p class="text-gray-700"><span class="font-medium">会社名:</span> {{ $job->company->name }}
                            </p>
                            @if ($job->company->business_content)
                                <p class="text-gray-700"><span class="font-medium">事業内容:</span>
                                    {{ $job->company->business_content }}</p>
                            @endif
                            @if ($job->company->employees)
                                <p class="text-gray-700"><span class="font-medium">従業員数:</span>
                                    {{ $job->company->employees }}</p>
                            @endif
                            @if ($job->company->headquarters)
                                <p class="text-gray-700"><span class="font-medium">本社所在地:</span>
                                    {{ $job->company->headquarters }}</p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- 応募ボタン -->
        @auth
            <div class="mt-8 flex justify-center">
                @if (session('success'))
                    <div class="bg-green-100 text-green-800 p-2 mb-4">{{ session('success') }}</div>
                @endif
                @php
                    $alreadyApplied = $job
                        ->applications()
                        ->where('user_id', auth()->id())
                        ->exists();
                @endphp
                @if (!$alreadyApplied)
                    <form method="POST" action="{{ route('hello_work_job.apply', $job) }}">
                        @csrf
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded text-lg font-bold hover:bg-blue-700">この求人に応募する</button>
                    </form>
                @else
                    <div class="text-green-700 font-bold">応募済みです</div>
                @endif
            </div>
        @endauth
    </div>
</x-layout>
