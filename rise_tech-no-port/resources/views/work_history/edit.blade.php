<x-layout title="Work History Edit">
    <div class="container mx-auto max-w-2xl py-8">
        <h2 class="text-2xl font-bold mb-6">職務経歴書 作成・編集</h2>
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-2 mb-4">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route('work_history.update') }}">
            @csrf
            @method('POST')
            <div class="mb-4">
                <label class="block font-bold">職務要約</label>
                <textarea name="summary" class="border rounded w-full p-2">{{ old('summary', $workHistory->summary) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="block font-bold">スキル</label>
                <textarea name="skills" class="border rounded w-full p-2">{{ old('skills', $workHistory->skills) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="block font-bold">資格</label>
                <textarea name="license" class="border rounded w-full p-2">{{ old('license', $workHistory->license) }}</textarea>
            </div>
            <div class="mb-4">
                <label class="block font-bold">自己PR</label>
                <textarea name="appeal" class="border rounded w-full p-2">{{ old('appeal', $workHistory->appeal) }}</textarea>
            </div>
            <div x-data="companyForm()">
                <template x-for="(company, cidx) in companies" :key="company._id">
                    <div class="mb-6 border p-3 rounded bg-gray-50">
                        <div class="flex gap-2 mb-2">
                            <label class="font-bold">会社名</label>
                            <input type="text" class="border rounded w-full p-2"
                                :name="`companies[${cidx}][company_name]`" x-model="company.company_name">
                            <button type="button" class="bg-red-500 text-white px-2 py-1 rounded"
                                @click="removeCompany(cidx)">削除</button>
                        </div>
                        <div class="flex gap-2 mb-2">
                            <label>入社年月</label>
                            <input type="month" class="border rounded p-2" :name="`companies[${cidx}][start_date]`"
                                x-model="company.start_date">
                            <label>退社年月</label>
                            <input type="month" class="border rounded p-2" :name="`companies[${cidx}][end_date]`"
                                x-model="company.end_date">
                            <label>雇用形態</label>
                            <input type="text" class="border rounded p-2"
                                :name="`companies[${cidx}][employment_type]`" x-model="company.employment_type">
                        </div>
                        <div class="mb-2">
                            <label>事業内容</label>
                            <input type="text" class="border rounded w-full p-2"
                                :name="`companies[${cidx}][business_content]`" x-model="company.business_content">
                        </div>
                        <div class="flex gap-2 mb-2">
                            <label>資本金</label>
                            <input type="text" class="border rounded p-2" :name="`companies[${cidx}][capital]`"
                                x-model="company.capital">
                            <label>従業員数</label>
                            <input type="text" class="border rounded p-2" :name="`companies[${cidx}][employees]`"
                                x-model="company.employees">
                        </div>
                        <div class="ml-4 mt-2">
                            <h4 class="font-bold mb-2">プロジェクト</h4>
                            <template x-for="(project, pidx) in company.projects" :key="project._id">
                                <div class="mb-2 border p-2 rounded bg-white">
                                    <div class="flex gap-2 mb-1">
                                        <label>開始</label>
                                        <input type="month" class="border rounded p-2"
                                            :name="`companies[${cidx}][projects][${pidx}][start_date]`"
                                            x-model="project.start_date">
                                        <label>終了</label>
                                        <input type="month" class="border rounded p-2"
                                            :name="`companies[${cidx}][projects][${pidx}][end_date]`"
                                            x-model="project.end_date">
                                        <button type="button" class="bg-red-400 text-white px-2 py-1 rounded"
                                            @click="removeProject(cidx, pidx)">削除</button>
                                    </div>
                                    <div>
                                        <label>業務内容・実績等</label>
                                        <textarea class="border rounded w-full p-2 mt-1" :name="`companies[${cidx}][projects][${pidx}][body]`"
                                            x-model="project.body"></textarea>
                                    </div>
                                </div>
                            </template>
                            <button type="button" class="bg-green-400 text-white px-2 py-1 rounded"
                                @click="addProject(cidx)">＋プロジェクト追加</button>
                        </div>
                    </div>
                </template>
                <button type="button" class="bg-blue-500 text-white px-3 py-1 rounded mb-4"
                    @click="addCompany">＋会社追加</button>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">保存</button>
            <button type="submit"formaction="{{ route('work-history.draft.save') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded">一時保存する</button>
        </form>
    </div>
    <script>
        function companyForm() {
            const initialCompanies =
                {{ Js::from(
                    $companies->map(function ($c) {
                        return [
                            'company_name' => $c->company_name,
                            'start_date' => $c->start_date,
                            'end_date' => $c->end_date,
                            'employment_type' => $c->employment_type,
                            'business_content' => $c->business_content,
                            'capital' => $c->capital,
                            'employees' => $c->employees,
                            'projects' => $c->workProjectHistories->map(
                                    fn($p) => [
                                        'start_date' => $p->start_date,
                                        'end_date' => $p->end_date,
                                        'body' => $p->body,
                                    ],
                                )->toArray(),
                        ];
                    }),
                ) }};
            let idCounter = 0;
            const companies = initialCompanies.length ? initialCompanies.map(c => ({
                ...c,
                _id: idCounter++,
                projects: c.projects.map(p => ({
                    ...p,
                    _id: idCounter++
                }))
            })) : [{
                company_name: '',
                start_date: '',
                end_date: '',
                employment_type: '',
                business_content: '',
                capital: '',
                employees: '',
                projects: [{
                    start_date: '',
                    end_date: '',
                    body: '',
                    _id: 0
                }],
                _id: 0
            }];
            return {
                companies,
                addCompany() {
                    this.companies.push({
                        company_name: '',
                        start_date: '',
                        end_date: '',
                        employment_type: '',
                        business_content: '',
                        capital: '',
                        employees: '',
                        projects: [{
                            start_date: '',
                            end_date: '',
                            body: '',
                            _id: idCounter++
                        }],
                        _id: idCounter++
                    });
                },
                removeCompany(idx) {
                    if (this.companies.length > 1) this.companies.splice(idx, 1);
                },
                addProject(cidx) {
                    this.companies[cidx].projects.push({
                        start_date: '',
                        end_date: '',
                        body: '',
                        _id: idCounter++
                    });
                },
                removeProject(cidx, pidx) {
                    if (this.companies[cidx].projects.length > 1) this.companies[cidx].projects.splice(pidx, 1);
                },
            };
        }
    </script>
</x-layout>
