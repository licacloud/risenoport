<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta charset="UTF-8">
    <title>履歴書</title>
    <style type="text/css">
        body,
        div,
        table,
        thead,
        tbody,
        tfoot,
        tr,
        th,
        td,
        p {
            font-family: "ipaexm";
            font-size: x-small;
        }

        body {
            width: 210mm;
        }

        table {
            table-layout: fixed;
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 0 10px;
            border: 0.5px solid #000;
        }

        /* 線のついていない部分はそのまま */
        .no-border {
            border: none;
        }

        .no-border-top {
            border-top: none;
        }

        .no-border-bottom {
            border-bottom: none;
        }

        .no-border-left {
            border-left: none;
        }

        .no-border-right {
            border-right: none;
        }

        /* 隣接するセルの境界線の重なりを防ぐ */
        td+td {
            border-left: none;
        }

        tr+tr td {
            border-top: none;
        }
    </style>

</head>

<body>
    <table cellspacing="0" border="0">
        <!-- 列の比率を100%に調整 -->
        <colgroup>
            <col style="width:30mm">
            <col style="width:20mm">
            <col style="width:110mm">
            <col style="width:50mm">
        </colgroup>
        <tr>
            <td class="no-border" height="32" colspan="3" align="left" valign="middle">
                <font size="7">履　歴　書</font>
            </td>
            <td style="padding-bottom: 5px;" class="no-border" align="right" valign="bottom">
                <font size="3">{{ date('Y年 m月 d日') }}　現在</font>
            </td>
        </tr>
        <tr>
            <td class="no-border-right" height="28" align="left" valign="middle">
                <font size="2">ふりがな</font>
            </td>
            <td class="no-border-left" colspan="3" align="left" valign="middle">
                <font size="4">{{ $profile->last_name_kana }}　{{ $profile->first_name_kana }}</font>
            </td>
        </tr>
        <tr>
            <td class="no-border-bottom" colspan="4" height="28" align="left" valign="middle">
                <font size="2">氏　　名</font>
            </td>
        </tr>
        <tr>
            <td class="no-border-right no-border-top" height="57" align="left" valign="middle"></td>
            <td class="no-border-left no-border-top" colspan="3" align="left" valign="middle">
                <font size="7">{{ $profile->last_name }}　{{ $profile->first_name }}</font>
            </td>
        </tr>
        <tr>
            <td height="28" colspan="3" align="right" valign="middle">
                <font size="3">
                    {{ date('Y年 m月 d日', strtotime($profile->birth_date)) }}　生　（満　{{ \Carbon\Carbon::parse($profile->birth_date)->age }}　歳）
                </font>
            </td>
            <td class="no-border-left" align="left" valign="middle">
                <font size="3">※性別　　{{ $profile->gender?->label() }}</font>
            </td>
        </tr>
        <tr>
            <td class="no-border-right" height="23" align="left" valign="middle">
                <font size="3">ふりがな</font>
            </td>
            <td class="no-border-left" colspan="2" align="left" valign="middle">
                <font size="3">{{ $profile->address_kana }}</font>
            </td>
            <td align="left" valign="middle">
                <font size="3">電話</font>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 5px;" class="no-border-right no-border-bottom" height="15" align="left"
                valign="middle">
                <font size="3">現住所　〒</font>
            </td>
            <td style="padding-top: 5px;" class="no-border-left no-border-bottom" colspan="2" align="left"
                valign="middle">
                <font size="3">{{ $profile->zip_code }}</font>
            </td>
            <td style="padding-top: 5px;" rowspan="2" align="center" valign="middle">
                <font size="3">{{ $profile->phone_number }}</font>
            </td>
        </tr>
        <tr>
            <td height="60" colspan="3" class="no-border-top" align="left" valign="middle">
                <font size="6">{{ $profile->address }}</font>
            </td>
        </tr>
        <tr>
            <td class="no-border-right" height="23" align="left" valign="middle">
                <font size="3">ふりがな</font>
            </td>
            <td class="no-border-left" colspan="2" align="left" valign="middle">
                <font size="3">{{ $profile->contact_address_kana }}</font>
            </td>
            <td align="left" valign="middle">
                <font size="3">電話</font>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 5px;" class="no-border-right no-border-bottom" height="15" align="left"
                valign="middle">
                <font size="3">連絡先　〒</font>
            </td>
            <td style="padding-top: 5px;" class="no-border-left no-border-right no-border-bottom" align="left"
                valign="middle">
                <font size="3">{{ $profile->contact_zip_code }}</font>
            </td>
            <td class="no-border-left no-border-bottom"
                style="padding-top: 5px; overflow: visible; white-space: nowrap;" align="right" valign="middle">
                <font size="3">（現住所以外に連絡を希望する場合のみ記入）</font>
            </td>
            <td style="padding-top: 5px;" rowspan="2" align="center" valign="middle">
                <font size="3">{{ $profile->contact_phone_number }}</font>
            </td>
        </tr>
        <tr>
            <td height="60" class="no-border-top" colspan="3" align="left" valign="middle">
                <font size="6">{{ $profile->contact_address }}</font>
            </td>
        </tr>
        <tr>
            <td class="no-border" colspan=5 height="10" align="left" valign="middle"></td>
        </tr>

        <tr>
            <td height="42" align="center" valign="middle">
                <font size="4">年</font>
            </td>
            <td align="center" valign="middle">
                <font size="4">月</font>
            </td>
            <td colspan="2" align="center" valign="middle">
                <font size="4">学　歴・職　歴（各別にまとめて書く）</font>
            </td>
        </tr>
        @for ($i = 0; $i < 21; $i++)
            <x-career-line align="left" :career="$careers->get($i)" isLast="{{ $i === 20 }}"></x-career-line>
        @endfor

        <tr>
            <td class="no-border" height="10" colspan="4" align="left" valign="middle"></td>
        </tr>
        <tr>
            <td height="42" align="center" valign="middle">
                <font size="4">年</font>
            </td>
            <td align="center" valign="middle">
                <font size="4">月</font>
            </td>
            <td colspan="2" align="center" valign="middle">
                <font size="4">免　許・資　格</font>
            </td>
        </tr>
        @for ($i = 0; $i < 6; $i++)
            <x-career-line :career="$licenseCareers->get($i)" isLast="{{ $i === 5 }}"></x-career-line>
        @endfor
        <tr>
            <td class="no-border" height="10" colspan="4" align="left" valign="middle"></td>
        </tr>

        <tr>
            <td height="28" colspan="4" align="left" valign="middle">
                <font size="4">志望の動機、特技、好きな学科、アピールポイントなど</font>
            </td>
        </tr>
        <tr>
            <td height="150" colspan=4 align="left" valign=top>
                <font size="4">{!! nl2br(e($profile->appeal)) !!}</font>
            </td>
        </tr>
        <tr>
            <td class="no-border" height="10" colspan="4" align="left" valign="middle"></td>
        </tr>

        <tr>
            <td height="28" colspan="4" align="left" valign="middle">
                <font size="4">本人希望記入欄（特に給料・職種・勤務時間・勤務地・その他についての希望などがあれば記入）
                </font>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 5px;" height="110" colspan="4" align="left" valign="top">
                <font size="4">{!! nl2br(e($profile->requirements)) !!}</font>
            </td>
        </tr>
        <tr>
            <td class="no-border" colspan="4" height="10" align="left" valign="middle"></td>
        </tr>
        <tr>
            <td class="no-border" colspan="4" align="left" valign="middle">
                <font size="2">※「性別」欄：記載は任意です。未記載とすることも可能です。</font>
            </td>
        </tr>
    </table>
</body>

</html>
