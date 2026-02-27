<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <title></title>
    <meta name="generator" content="LibreOffice 24.2.7.2 (Linux)" />
    <meta name="created" content="00:00:00" />
    <meta name="changed" content="00:00:00" />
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
            font-family: "ＭＳ Ｐゴシック";
            font-size: x-small
        }

        a.comment-indicator:hover+comment {
            background: #ffd;
            position: absolute;
            display: block;
            border: 1px solid black;
            padding: 0.5em;
        }

        a.comment-indicator {
            background: red;
            display: inline-block;
            border: 1px solid black;
            width: 0.5em;
            height: 0.5em;
        }

        comment {
            display: none;
        }
    </style>

</head>

<body>
    <center>
        <table cellspacing="0" border="0">
            <colgroup width="16"></colgroup>
            <colgroup width="84"></colgroup>
            <colgroup width="40"></colgroup>
            <colgroup width="179"></colgroup>
            <colgroup width="47"></colgroup>
            <colgroup width="66"></colgroup>
            <colgroup width="81"></colgroup>
            <colgroup width="64"></colgroup>
            <colgroup width="34"></colgroup>
            <colgroup width="152"></colgroup>
            <colgroup width="38"></colgroup>
            <colgroup width="16"></colgroup>
            <colgroup width="84"></colgroup>
            <colgroup width="40"></colgroup>
            <colgroup width="399"></colgroup>
            <colgroup width="80"></colgroup>
            <colgroup width="140"></colgroup>
            <tr>
                <td height="32" align="left" valign="middle"></td>
                <td colspan=3 align="left" valign="middle">
                    <font face="Noto Sans" size=5>履　歴　書</font>
                </td>
                <td colspan=6 align="right" valign="middle">
                    <font face="Noto Sans" size="2">{{ date('Y年 m月 d日') }}　現在</font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    align="center" valign="middle">
                    <font face="Noto Sans" size=2>年</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" align="center"
                    valign="middle">
                    <font face="Noto Sans" size=2>月</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" colspan=3 align="center"
                    valign="middle">
                    <font face="Noto Sans" size=2>学　歴・職　歴（各別にまとめて書く）</font>
                </td>
            </tr>
            <tr>
                <td colspan="12" height="15" align="left" valign="middle"></td>
                <x-career-line align="right" :career="$careers->get(15)"></x-career-line>
            </tr>
            <tr>
                <td height="23" align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000"
                    align="left" valign="middle">
                    <font face="Noto Sans" size=2>　ふりがな</font>
                </td>
                <td style="border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=8 align="center" valign="middle">
                    <font face="HG正楷書体-PRO">{{ $profile->last_name_kana }}　{{ $profile->first_name_kana }}</font>
                </td>
            </tr>
            <tr>
                <td height="17" align="left" valign="middle"></td>
                <td style="border-left: 1px solid #000000" align="left" valign="middle">
                    <font face="Noto Sans" size=2>　氏　　名</font>
                </td>
                <td colspan="8" style="border-right: 1px solid #000000" align="center" valign="middle">
                    <font face="ＭＳ 明朝"></font>
                </td>
                <td colspan="2" align="left" valign="middle"></td>
                <x-career-line align="right" :career="$careers->get(16)"></x-career-line>
            </tr>
            <tr>
                <td height="19" align="left" valign="middle"></td>
                <td style="border-left: 1px solid #000000" align="left" valign="middle" rowspan=3></td>
                <td style="border-right: 1px solid #000000" colspan=8 rowspan=3 align="center" valign="middle">
                    <font face="HG正楷書体-PRO" size=6>{{ $profile->last_name }}　{{ $profile->first_name }}</font>
                </td>
            </tr>
            <tr>
                <td height="19" align="left" valign="middle"></td>
                <td colspan="2" align="left" valign="middle"></td>
                <x-career-line align="right" :career="$careers->get(17)"></x-career-line>
            </tr>
            <tr>
                <td height="19" align="left" valign="middle"></td>
                <td colspan=2 align="center" valign="middle"></td>
            </tr>
            <tr>
                <td height="15" align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;" colspan=6 rowspan=2
                    align="right" valign="middle">
                    <font face="Noto Sans" size=2>
                        {{ date('Y年 m月 d日', strtotime($profile->birth_date)) }}　生　（満　{{ \Carbon\Carbon::parse($profile->birth_date)->age }}　歳）
                    </font>
                </td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000" align="center"
                    valign="middle">
                    <font face="Noto Sans" size=2>※性別</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" colspan=2 rowspan=2
                    align="center" valign="middle">
                    <font face="HG正楷書体-PRO" size=3>{{ $profile->gender?->label() }}</font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
                <x-career-line align="right" :career="$careers->get(19)"></x-career-line>
            </tr>
            <tr>
                <td height="18" align="left" valign="middle"></td>
                <td style="border-left: 1px solid #000000" align="right" valign="middle">
                    <font face="ＭＳ 明朝"></font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="23" align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000" align="left"
                    valign="middle">
                    <font face="Noto Sans" size=2>　ふりがな</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" colspan=7 align="left"
                    valign="middle">
                    <font face="HG正楷書体-PRO">{{ $profile->address_kana }}</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" align="left"
                    valign="middle">
                    <font face="Noto Sans" size=2>　電話</font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
                <x-career-line align="right" :career="$careers->get(19)"></x-career-line>
            </tr>
            <tr>
                <td height="15" align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000" rowspan=2 align="left"
                    valign="middle">
                    <font face="Noto Sans" size=2>　現住所　〒</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" colspan=7 rowspan=2
                    align="left" valign="middle">
                    <font face="HG正楷書体-PRO">{{ $profile->zip_code }}</font>
                </td>
                <td style="border-right: 1px solid #000000" rowspan=4 align="center" valign="middle">
                    <font face="HG正楷書体-PRO">{{ $profile->phone_number }}</font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="7" align="left" valign="middle"></td>
                <td colspan=2 align="left" valign="middle"></td>
                <x-career-line align="right" :career="$careers->get(20)"></x-career-line>
            </tr>
            <tr>
                <td height="31" align="left" valign="middle"></td>
                <td style="border-left: 1px solid #000000; border-right: 1px solid #000000" colspan=8 rowspan=2
                    align="middle" valign="middle">
                    <font face="HG正楷書体-PRO" size=4>{{ $profile->address }}</font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="19" align="left" valign="middle"></td>
                <td colspan=2 align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    rowspan=2 align="center" valign="middle">
                    <font face="Noto Sans" size=2>年</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" rowspan=2 align="center"
                    valign="middle">
                    <font face="Noto Sans" size=2>月</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" colspan=3 rowspan=2
                    align="center" valign="middle">
                    <font face="Noto Sans" size=2>免　許・資　格</font>
                </td>
            </tr>
            <tr>
                <td height="12" align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000" rowspan=2 align="left"
                    valign="middle">
                    <font face="Noto Sans" size=2>　ふりがな</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" colspan=7 rowspan=2
                    align="left" valign="middle">
                    <font face="HG正楷書体-PRO">{{ $profile->contact_address_kana }}</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" rowspan=2 align="left"
                    valign="middle">
                    <font face="Noto Sans" size=2>　電話</font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="10" align="left" valign="middle"></td>
                <td colspan=2 align="left" valign="middle"></td>
                <x-career-line align="right" rowSpan=3 :career="$licenseCareers->get(0)"></x-career-line>
            </tr>
            <tr>
                <td style="height: 20px;" align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000" align="left"
                    valign="middle">
                    <font face="Noto Sans" size=2>　連絡先　〒</font>
                </td>
                <td style="border-top: 1px solid #000000" colspan=2 align="left" valign="middle">
                    <font face="HG正楷書体-PRO">{{ $profile->contact_zip_code }}</font>
                </td>
                <td style="border-top: 1px solid #000000" colspan=4 align="left" valign="middle">
                    <font face="Noto Sans" size=1>（現住所以外に連絡を希望する場合のみ記入）</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" align="left"
                    valign="middle">
                    <font face="ＭＳ Ｐ明朝"></font>
                </td>
                <td style="border-bottom: 1px solid #000000; border-right: 1px solid #000000" rowspan=4 align="center"
                    valign="middle">
                    <font face="HG正楷書体-PRO">{{ $profile->contact_phone_number }}</font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="6" align="left" valign="middle"></td>
                <td style="border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=8 rowspan=3 align="middle" valign="middle">
                    <font face="HG正楷書体-PRO" size=4>{{ $profile->address_kana }}</font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="32" align="left" valign="middle"></td>
                <td colspan=2 align="left" valign="middle"></td>
                <x-career-line align="right" :career="$licenseCareers->get(1)"></x-career-line>
            </tr>
            <tr>
                <td height="6" align="left" valign="middle"></td>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="22" align="left" valign="middle"></td>
                <td colspan=11 align="left" valign="middle"></td>
                <x-career-line align="right" :career="$licenseCareers->get(2)"></x-career-line>
            </tr>
            <tr>
                <td height="16" align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    rowspan=2 align="center" valign="middle">
                    <font face="Noto Sans" size=2>年</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" rowspan=2 align="center"
                    valign="middle">
                    <font face="Noto Sans" size=2>月</font>
                </td>
                <td style="border-top: 1px solid #000000; border-right: 1px solid #000000" colspan=7 rowspan=2
                    align="center" valign="middle">
                    <font face="Noto Sans" size=2>学　歴・職　歴（各別にまとめて書く）</font>
                </td>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="16" align="left" valign="middle"></td>
                <td colspan=2 align="left" valign="middle"></td>
                <x-career-line align="right" :career="$licenseCareers->get(3)"></x-career-line>
            </tr>
            <tr>
                <td height="22" align="left" valign="middle"></td>
                <x-career-line align="left" :career="$careers->get(0)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="16" align="left" valign="middle"></td>
                <td colspan=2 align="left" valign="middle"></td>
                <x-career-line align="right" :career="$licenseCareers->get(4)"></x-career-line>
            </tr>
            <tr>
                <td height="22" align="left" valign="middle"></td>
                <x-career-line align="left" :career="$careers->get(1)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="16" align="left" valign="middle"></td>
                <td colspan=2 align="left" valign="middle"></td>
                <x-career-line align="right" isLast="true" :career="$licenseCareers->get(5)"></x-career-line>
            </tr>
            <tr>
                <td height="22" align="left" valign="middle"></td>
                <x-career-line align="left" :career="$careers->get(2)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="16" align="left" valign="middle"></td>
                <td colspan=7 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="30" align="left" valign="middle"></td>
                <x-career-line align="left" :career="$careers->get(3)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000;border-right: 1px solid #000000"
                    colspan=5 align="left" valign="middle">
                    <font face="Noto Sans" size=2>　志望の動機、特技、好きな学科、アピールポイントなど</font>
                </td>
            </tr>
            <tr>
                <td height="8" align="left" valign="middle"></td>
                <td colspan=2 align="left" valign="middle"></td>
                <td style="padding: 10px; border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=5 rowspan=8 align="left" valign=top>
                    <font face="HG正楷書体-PRO" size=4>{!! nl2br(e($profile->appeal)) !!}</font>
                </td>
            </tr>
            <tr>
                <td height="40" align="left" valign="middle"></td>
                <x-career-line align="left" rowSpan=1 :career="$careers->get(4)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="40" align="left" valign="middle"></td>
                <x-career-line align="left" rowSpan=1 :career="$careers->get(5)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="40" align="left" valign="middle"></td>
                <x-career-line align="left" rowSpan=1 :career="$careers->get(6)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="40" align="left" valign="middle"></td>
                <x-career-line align="left" rowSpan=1 :career="$careers->get(7)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="40" align="left" valign="middle"></td>
                <x-career-line align="left" rowSpan=1 :career="$careers->get(8)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="40" align="left" valign="middle"></td>
                <x-career-line align="left" rowSpan=1 :career="$careers->get(9)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="22" align="left" valign="middle"></td>
                <x-career-line align="left" rowSpan=2 :career="$careers->get(10)"></x-career-line>
                <td colspan=7 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="16" align="left" valign="middle"></td>
                <td colspan=16 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="28" align="left" valign="middle"></td>
                <x-career-line align="left" rowSpan=2 :career="$careers->get(11)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
                <td style="border-top: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=5 rowspan=2 align="left" valign="middle">
                    <font face="Noto Sans" size=2>　本人希望記入欄（特に給料・職種・勤務時間・勤務地・その他についての希望などがあれば記入）
                    </font>
                </td>
            </tr>
            <tr>
                <td height="10" align="left" valign="middle"></td>
                <td colspan=7 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="40" align="left" valign="middle"></td>
                <x-career-line rowSpan=1 align="left" :career="$careers->get(12)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
                <td rowspan=3
                    style="padding:10px; border-top: 1px solid #000000; border-bottom: 1px solid #000000; border-left: 1px solid #000000; border-right: 1px solid #000000"
                    colspan=5 align="left" valign="top">
                    <font face="HG正楷書体-PRO" size=4>{!! nl2br(e($profile->requirements)) !!}</font>
                </td>
            </tr>
            <tr>
                <td height="40" align="left" valign="middle"></td>
                <x-career-line rowSpan=1 align="left" :career="$careers->get(13)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="40" align="left" valign="middle"></td>
                <x-career-line rowSpan=1 align="left" isLast="true" :career="$careers->get(14)"></x-career-line>
                <td colspan=2 align="left" valign="middle"></td>
            </tr>
            <tr>
                <td colspan="16" height="10" align="left" valign="middle"></td>
            </tr>
            <tr>
                <td height="18" align="left" valign="middle"></td>
                <td colspan="16" align="left" valign="middle">
                    <font face="Noto Sans" size=1>※「性別」欄：記載は任意です。未記載とすることも可能です。</font>
                </td>
            </tr>
        </table>
    </center>
</body>

</html>
