<x-layout title="Profile Edit">
    <div class="container mx-auto max-w-2xl py-8">
        <h2 class="text-2xl font-bold mb-6">履歴書 作成・編集</h2>
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-2 mb-4">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            <div class="mb-4">
                <label class="block font-bold">姓</label>
                <input type="text" name="last_name" value="{{ old('last_name', $profile->last_name) }}"
                    class="border rounded w-full p-2">
            </div>
            <div class="mb-4">
                <label class="block font-bold">姓（かな）</label>
                <input type="text" name="last_name_kana"
                    value="{{ old('last_name_kana', $profile->last_name_kana) }}" class="border rounded w-full p-2">
            </div>
            <div class="mb-4">
                <label class="block font-bold">名</label>
                <input type="text" name="first_name" value="{{ old('first_name', $profile->first_name) }}"
                    class="border rounded w-full p-2">
            </div>
            <div class="mb-4">
                <label class="block font-bold">名（かな）</label>
                <input type="text" name="first_name_kana"
                    value="{{ old('first_name_kana', $profile->first_name_kana) }}" class="border rounded w-full p-2">
                <div class="mb-4">
                    <label class="block font-bold">生年月日</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $profile->birth_date) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">性別</label>
                    <select name="gender" class="border rounded w-full p-2">
                        <option value="">選択してください</option>
                        @foreach (\App\Enums\Gender::cases() as $gender)
                            <option value="{{ $gender->value }}"
                                {{ old('gender', $profile->gender?->value) === $gender->value ? 'selected' : '' }}>
                                {{ $gender->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block font-bold">電話番号</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $profile->phone_number) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">メールアドレス</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">郵便番号</label>
                    <input type="text" name="zip_code" value="{{ old('zip_code', $profile->zip_code) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">住所</label>
                    <input type="text" name="address" value="{{ old('address', $profile->address) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">住所（かな）</label>
                    <input type="text" name="address_kana" value="{{ old('address_kana', $profile->address_kana) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">連絡先郵便番号</label>
                    <input type="text" name="contact_zip_code"
                        value="{{ old('contact_zip_code', $profile->contact_zip_code) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">連絡先住所</label>
                    <input type="text" name="contact_address"
                        value="{{ old('contact_address', $profile->contact_address) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">連絡先住所（かな）</label>
                    <input type="text" name="contact_address_kana"
                        value="{{ old('contact_address_kana', $profile->contact_address_kana) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">連絡先電話番号</label>
                    <input type="text" name="contact_phone_number"
                        value="{{ old('contact_phone_number', $profile->contact_phone_number) }}"
                        class="border rounded w-full p-2">
                </div>
                <div class="mb-4">
                    <label class="block font-bold">自己PR</label>
                    <textarea name="appeal" class="border rounded w-full p-2">{{ old('appeal', $profile->appeal) }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="block font-bold">本人希望欄</label>
                    <textarea name="requirements" class="border rounded w-full p-2">{{ old('requirements', $profile->requirements) }}</textarea>
                </div>

                <div x-data="careerForm()">
                    @foreach ([\App\Enums\CareerType::EDUCATION, \App\Enums\CareerType::WORK, \App\Enums\CareerType::LICENSE] as $type)
                        <h3 class="text-xl font-bold mt-8 mb-2">{{ $type->label() }}</h3>
                        <template x-for="(career, idx) in careers['{{ $type->value }}']" :key="career._id">
                            <div class="mb-4 border p-2 rounded flex flex-col md:flex-row md:items-end gap-2">
                                <input type="hidden" :name="`careers[${career._id}][type]`"
                                    value="{{ $type->value }}">
                                <div class="flex-1">
                                    <label>年月</label>
                                    <input type="month" class="border rounded w-full p-2"
                                        :name="`careers[${career._id}][target_date]`" x-model="career.target_date">
                                </div>
                                <div class="flex-1">
                                    <label>内容</label>
                                    <input type="text" class="border rounded w-full p-2"
                                        :name="`careers[${career._id}][body]`" x-model="career.body">
                                </div>
                                <button type="button"
                                    class="bg-red-500 text-white px-2 py-1 rounded self-start md:self-auto"
                                    @click="removeCareer('{{ $type->value }}', idx)">削除</button>
                            </div>
                        </template>
                        <button type="button" class="bg-green-500 text-white px-3 py-1 rounded mb-4"
                            @click="addCareer('{{ $type->value }}')">＋追加</button>
                    @endforeach
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">保存</button>
                <button type="submit"formaction="{{ route('profile.draft.save') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded">一時保存する</button>
        </form>
    </div>
    <script>
        function careerForm() {
            // サーバー側の初期値をJS配列に変換
            const initialCareers =
                {{ Js::from(
                    $careers->map(
                        fn($c) => [
                            'type' => $c->type,
                            'target_date' => $c->target_date,
                            'body' => $c->body,
                        ],
                    ),
                ) }}
            let idCounter = 0;
            const types = ['education', 'work', 'license'];
            const careers = {
                education: [],
                work: [],
                license: []
            };
            for (const c of initialCareers) {
                const t = c.type;
                careers[t].push({
                    ...c,
                    _id: idCounter++
                });
            }
            // 空欄1つずつ用意
            for (const t of types) {
                if (careers[t].length === 0) careers[t].push({
                    type: t,
                    target_date: '',
                    body: '',
                    _id: idCounter++
                });
            }
            return {
                careers,
                addCareer(type) {
                    this.careers[type].push({
                        type,
                        target_date: '',
                        body: '',
                        _id: idCounter++
                    });
                },
                removeCareer(type, idx) {
                    if (this.careers[type].length > 1) {
                        this.careers[type].splice(idx, 1);
                    }
                },
            };
        }
    </script>
</x-layout>
