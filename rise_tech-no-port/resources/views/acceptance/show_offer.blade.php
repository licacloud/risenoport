<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>内定承諾書</title>
    <style>
        body {
            font-family: "ipaexm";
            width: 210mm;
            margin: 0 auto;
            font-size: 12px;
        }



        .status-box {
            text-align: center;
            border: 1px solid #aaa;
            display: inline-block;
            padding: 6px 12px;
            border-radius: 5px;
            background-color: #f9f9f9;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .status-highlight {
            color: red;
            font-weight: bold;
        }

        .pdf-box {
            width: 100%;
            border: 1px solid #000;
            padding: 10px;
            text-align: center;
            margin-bottom: 15px;
        }

        .info-box {
            text-align: left;
        }

        .info-box p {
            margin: 5px 0;
        }

        .highlight {
            font-weight: bold;
            color: #d9534f;
        }

        .date-choice {
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .actions {
            text-align: center;
            margin-top: 30px;
        }

        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-accept {
            background-color: #007bff;
            color: white;
        }

        .btn-decline {
            background-color: #d9534f;
            color: white;
        }

        a {
            color: blue;
            text-decoration: underline;
        }
    </style>
</head>


<body>
    <div class="title">内定承諾書</div>

    @if (isset($acceptance) && $acceptance->status === 'accepted')
        <div class="message" style="color: green; font-weight: bold; margin: 20px 0;">
            内定を承諾しました。
        </div>
    @elseif (isset($decline) && $decline->status === 'declined')
        <div class="message" style="color: green; font-weight: bold; margin: 20px 0;">
            辞退しました。
        </div>
    @else
        <div class="pdf-box">
            <div class="info-box">
                <p>氏名：<span class="highlight">{{ $user->name }}</span></p>
                <p>契約期間：<span class="highlight">{{ $job->contract_period }}</span></p>
                <p>就職の場所：<span class="highlight">{{ $job->address }}</span></p>
                <p>従事すべき職務の内容：<span class="highlight">{{ $job->description }}</span></p>
                <p>給与：<span class="highlight">{{ $job->base_salary }}</span></p>
                <p>労働時間：<span class="highlight">{{ $job->worktime1 }}</span></p>
                <p>休日：<span class="highlight">{{ $job->holiday }}</span></p>
            </div>
        </div>

        <div class="actions">
            <form action="{{ route('acceptance.confirm') }}" method="POST" style="display:inline-block;">
                @csrf
                <button type="submit" class="btn btn-accept">
                    内定を承諾する
                </button>
            </form>

            <a href="{{ route('decline.index', [], true) }}" class="btn btn-decline" style="margin-left:10px;">
                内定を辞退する
            </a>
        </div>
    @endif
</body>



</html>
