<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>職務経歴書</title>
    <style>
        body {
            width: 210mm;
            font-family: "ipaexm";
            font-size: 12pt;
            margin: 0;
            padding: 24px;
        }

        h1 {
            font-size: 16pt;
            text-align: center;
            margin: 0 0 12px;
        }

        .text-right {
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 16px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
        }

        th {
            background: #eee;
            text-align: center;
        }

        p {
            margin: 8px 0;
        }

        .section-title {
            margin: 16px 0 8px;
            font-weight: bold;
        }

        .indent {
            margin: 2px 0 2px 1em;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>職務経歴書</h1>
        <p class="text-right">{{ date('Y年 m月 d日') }}</p>
        <p class="text-right">
            {{ $workHistory->user?->profile?->last_name }}　{{ $workHistory->user?->profile?->first_name }}
        </p>

        <p class="section-title">■職務経歴要約</p>
        <p>{!! nl2br(e($workHistory->summary)) !!}</p>

        <p class="section-title">■職務経歴</p>
        @foreach ($workHistory->workCompanyHistories as $companyHistory)
            <p>◇{{ $companyHistory->company_name }}</p>
            <p class="indent">
                資本金：{{ $companyHistory->capital }}　従業員数：{{ $companyHistory->employees }}　雇用形態：{{ $companyHistory->employment_type }}
            </p>
            <p class="indent">事業内容：{{ $companyHistory->business_content }}</p>
            <table>
                <tr>
                    <th style="width: 140px;">期間</th>
                    <th>勤務先・業務内容</th>
                </tr>
                @foreach ($companyHistory->workProjectHistories as $projectHistory)
                    <tr>
                        <td>
                            {{ $projectHistory->start_date }}<br>
                            ～<br>
                            {{ $projectHistory->end_date }}
                        </td>
                        <td>{!! nl2br(e($projectHistory->body)) !!}</td>
                    </tr>
                @endforeach
            </table>
        @endforeach

        <p class="section-title">■生かせる能力・スキル</p>
        <p class="indent">{!! nl2br(e($workHistory->skills)) !!}</p>

        <p class="section-title">■取得資格</p>
        <p class="indent">{!! nl2br(e($workHistory->license)) !!}</p>


        <p class="section-title">■自己ＰＲ</p>
        <p class="indent">{!! nl2br(e($workHistory->appeal)) !!}</p>
    </div>
</body>

</html>
