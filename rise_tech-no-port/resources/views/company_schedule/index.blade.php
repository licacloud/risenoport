<div class="container" style="max-width: 800px; margin: 0 auto; text-align: center; padding: 20px;">
    <h2 style="margin-bottom: 30px;">日程調整</h2>

    <form id="scheduleForm" action="{{ route('company.schedule_adjustment.confirm') }}" method="POST">
        @csrf

        @for ($i = 1; $i <= 2; $i++)
            <div style="margin-bottom: 30px; display: flex; flex-direction: column; align-items: center;">
                <h4>候補{{ $i }}</h4>

                {{-- 日付・時間 --}}
                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px; justify-content: center;">
                    <input type="date" name="date{{ $i }}" value="{{ old('date' . $i) }}"
                        {{ $i === 1 ? 'required' : '' }} style="min-width: 150px;">

                    <select name="start_hour{{ $i }}" {{ $i === 1 ? 'required' : '' }}>
                        <option value="">--</option>
                        @for ($h = 0; $h <= 23; $h++)
                            <option value="{{ sprintf('%02d', $h) }}"
                                {{ old('start_hour' . $i) == sprintf('%02d', $h) ? 'selected' : '' }}>
                                {{ $h }} 時
                            </option>
                        @endfor
                    </select>

                    <select name="start_minute{{ $i }}" {{ $i === 1 ? 'required' : '' }}>
                        <option value="">--</option>
                        @foreach (['00', '15', '30', '45'] as $m)
                            <option value="{{ $m }}"
                                {{ old('start_minute' . $i) == $m ? 'selected' : '' }}>
                                {{ $m }} 分
                            </option>
                        @endforeach
                    </select>

                    〜

                    <select name="end_hour{{ $i }}" {{ $i === 1 ? 'required' : '' }}>
                        <option value="">--</option>
                        @for ($h = 0; $h <= 23; $h++)
                            <option value="{{ sprintf('%02d', $h) }}"
                                {{ old('end_hour' . $i) == sprintf('%02d', $h) ? 'selected' : '' }}>
                                {{ $h }} 時
                            </option>
                        @endfor
                    </select>

                    <select name="end_minute{{ $i }}" {{ $i === 1 ? 'required' : '' }}>
                        <option value="">--</option>
                        @foreach (['00', '15', '30', '45'] as $m)
                            <option value="{{ $m }}" {{ old('end_minute' . $i) == $m ? 'selected' : '' }}>
                                {{ $m }} 分
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- 面談方法 --}}
                <div class="method-group" data-group="{{ $i }}"
                    style="display: flex; justify-content: center; gap: 25px; margin-top: 10px;">
                    @foreach (['online' => 'オンライン', 'in_person' => '対面', 'phone' => '電話'] as $value => $label)
                        <label>
                            <input type="checkbox" name="method{{ $i }}[]" value="{{ $value }}"
                                {{ is_array(old('method' . $i)) && in_array($value, old('method' . $i)) ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>
        @endfor

        <div style="margin-top: 20px;">
            <button type="submit"
                style="
                background-color: #007bff;
                color: white;
                border: none;
                padding: 10px 25px;
                border-radius: 4px;
                cursor: pointer;">
                送信する
            </button>
        </div>
    </form>
</div>

{{-- ✅ JS validation --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('scheduleForm');
        const firstGroup = form.querySelector('.method-group[data-group="1"]');

        form.addEventListener('submit', function(e) {
            const checkboxes = firstGroup.querySelectorAll('input[type="checkbox"]');
            const oneChecked = Array.from(checkboxes).some(cb => cb.checked);

            if (!oneChecked) {
                e.preventDefault();
                alert('候補1の面談方法を1つ以上選択してください。');
                checkboxes[0].focus();
            }
        });
    });
</script>
