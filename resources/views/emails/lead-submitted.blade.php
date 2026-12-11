<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>{{ $category }}</title>
</head>
<body style="font-family: sans-serif; color: #161c21; line-height: 1.6;">
    <h2>ATIA Yazılım | Yeni {{ $category }}</h2>
    <table cellpadding="8" cellspacing="0" border="1" style="border-collapse: collapse; border-color: #d6e0ec;">
        @foreach($payload as $key => $value)
            @if(filled($value))
                <tr>
                    <th align="left" style="background: #eef4fa;">{{ $key }}</th>
                    <td>{{ $value }}</td>
                </tr>
            @endif
        @endforeach
    </table>
</body>
</html>
