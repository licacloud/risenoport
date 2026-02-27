<x-layout title="Top Page">
    <div class="w-full">
        <img class="w-full" src="/mv.jpg">
    </div>
    <div class="max-w-6xl mx-auto">
        <!-- 検索フォーム -->
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <form method="GET" action="{{ route('works.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">キーワード検索</label>
                        <input type="text" id="search" name="search" value="{{ request('search') }}"
                            placeholder="職種、会社名、勤務地など"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="employment_type" class="block text-sm font-medium text-gray-700 mb-1">雇用形態</label>
                        <select name="employment_type" id="employment_type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">すべて</option>
                            <option value="正社員" {{ request('employment_type') === '正社員' ? 'selected' : '' }}>正社員
                            </option>
                            <option value="契約社員" {{ request('employment_type') === '契約社員' ? 'selected' : '' }}>契約社員
                            </option>
                            <option value="派遣社員" {{ request('employment_type') === '派遣社員' ? 'selected' : '' }}>派遣社員
                            </option>
                            <option value="パート・アルバイト"
                                {{ request('employment_type') === 'パート・アルバイト' ? 'selected' : '' }}>
                                パート・アルバイト</option>
                        </select>
                    </div>

                    <div>
                        <label for="min_annual_salary" class="block text-sm font-medium text-gray-700 mb-1">年収</label>
                        <select name="min_annual_salary" id="min_annual_salary"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">指定なし</option>
                            <option value="3000000" {{ request('min_annual_salary') == '3000000' ? 'selected' : '' }}>
                                300万円以上</option>
                            <option value="4000000" {{ request('min_annual_salary') == '4000000' ? 'selected' : '' }}>
                                400万円以上</option>
                            <option value="5000000" {{ request('min_annual_salary') == '5000000' ? 'selected' : '' }}>
                                500万円以上</option>
                            <option value="6000000" {{ request('min_annual_salary') == '6000000' ? 'selected' : '' }}>
                                600万円以上</option>
                            <option value="7000000" {{ request('min_annual_salary') == '7000000' ? 'selected' : '' }}>
                                700万円以上</option>
                            <option value="8000000" {{ request('min_annual_salary') == '8000000' ? 'selected' : '' }}>
                                800万円以上</option>
                            <option value="10000000"
                                {{ request('min_annual_salary') == '10000000' ? 'selected' : '' }}>
                                1000万円以上</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_remote" value="1"
                                {{ request('is_remote') ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm text-gray-700">在宅勤務可</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        検索
                    </button>
                    <a href="{{ route('works.index') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        リセット
                    </a>
                </div>
            </form>
        </div>

        <!-- 求人一覧 -->
        <div class="space-y-4 grid grid-cols-3 md:grid-cols-3 gap-4">
            @forelse($newWorks as $work)
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h2 class="text-xl font-semibold text-gray-900 mb-2">
                                @if (get_class($work) === \App\Models\HelloWorkJob::class)
                                    <a href="{{ route('hello_work_job.show', $work) }}" class="hover:text-blue-600">
                                        {{ $work->title }}
                                    </a>
                                @elseif (get_class($work) === \App\Models\JobinsJob::class)
                                    <a href="{{ route('jobins_job.show', $work) }}" class="hover:text-blue-600">
                                        {{ $work->title }}
                                    </a>
                                @endif
                            </h2>

                            <div class="flex flex-wrap gap-4 text-sm text-gray-600 mb-3">
                                @if ($work->company)
                                    <span class="flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-6a1 1 0 00-1-1H9a1 1 0 00-1 1v6a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        {{ $work->company->name }}
                                    </span>
                                @endif

                                @if ($work->employment_type)
                                    <span class="flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $work->employment_type }}
                                    </span>
                                @endif

                                @if (get_class($work) === \App\Models\HelloWorkJob::class && $work->is_remote)
                                    <span class="flex items-center text-green-600">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 4a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1V8zm8 0a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1V8z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        在宅勤務可
                                    </span>
                                @elseif (get_class($work) === \App\Models\JobinsJob::class && $work->way_of_work)
                                    <span class="flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 4a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1V8zm8 0a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1V8z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        {{ $work->way_of_work }}
                                    </span>
                                @endif
                            </div>

                            @if ($work->address)
                                <div class="flex items-center text-sm text-gray-600 mb-2">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $work->address }}
                                    @if ($work->station)
                                        {{ $work->station ? '（' . $work->station . '）' : '' }}
                                    @endif
                                </div>
                            @endif

                            @if ($work->annual_salary_display)
                                <div class="flex items-center text-sm text-blue-600 font-medium">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    想定年収: {{ $work->annual_salary_display }}
                                </div>
                            @endif
                        </div>

                        <div class="ml-4 text-right">
                            @if (get_class($work) === \App\Models\HelloWorkJob::class)
                                <a href="{{ route('hello_work_job.show', $work) }}"
                                    style="background-color: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block;"
                                    onmouseover="this.style.backgroundColor='#1d4ed8'"
                                    onmouseout="this.style.backgroundColor='#2563eb'">
                                    詳細を見る
                                </a>
                            @elseif (get_class($work) === \App\Models\JobinsJob::class)
                                <a href="{{ route('jobins_job.show', $work) }}"
                                    style="background-color: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block;"
                                    onmouseover="this.style.backgroundColor='#1d4ed8'"
                                    onmouseout="this.style.backgroundColor='#2563eb'">
                                    詳細を見る
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white p-8 rounded-lg shadow text-center">
                    <p class="text-gray-500 text-lg">該当する求人が見つかりませんでした。</p>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>
