@php
    if (!$career) {
        $career = ['year' => '', 'month' => '', 'body' => ''];
    }
    if ($career['body'] === '学　歴' || $career['body'] === '職　歴') {
        $valign = 'center';
    } else {
        $valign = 'left';
    }
@endphp
<tr>
    <td height="42" align="center" valign="middle">
        <font size="4">{{ $career['year'] }}</font>
    </td>
    <td align="center" valign="middle">
        <font size="4">{{ $career['month'] }}</font>
    </td>
    <td colspan="2" align="{{ $valign }}" valign="middle">
        <font size="5">{{ $career['body'] }}</font>
    </td>
</tr>
