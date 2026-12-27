
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>د کرنې سیستم راپور</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 12px;
        }
        h1, h2 {
            color: #16803c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #888;
            padding: 7px;
            text-align: right;
        }
        th {
            background: #d9eadf;
        }
    </style>
</head>
<body>

<h1>د کرنې سیستم عمومي راپور</h1>

<h2>عمومي معلومات</h2>
<p>ټول کروندګر: {{ $totalFarmers }}</p>
<p>ټول محصولات: {{ $totalCrops }}</p>
<p>ټولې ځمکې: {{ $totalFields }}</p>

<h2>د کروندګرو راپور</h2>
<table>
    <tr>
        <th>نوم</th>
        <th>ټیلیفون</th>
        <th>ایمیل</th>
        <th>پته</th>
    </tr>
    @foreach($farmers as $farmer)
    <tr>
        <td>{{ $farmer->name }}</td>
        <td>{{ $farmer->phone }}</td>
        <td>{{ $farmer->email }}</td>
        <td>{{ $farmer->address }}</td>
    </tr>
    @endforeach
</table>

<h2>د محصولاتو راپور</h2>
<table>
    <tr>
        <th>نوم</th>
        <th>ډول</th>
        <th>فصل</th>
    </tr>
    @foreach($crops as $crop)
    <tr>
        <td>{{ $crop->name }}</td>
        <td>{{ $crop->type }}</td>
        <td>{{ $crop->season }}</td>
    </tr>
    @endforeach
</table>

<h2>د ځمکو راپور</h2>
<table>
    <tr>
        <th>نوم</th>
        <th>موقعیت</th>
        <th>مساحت</th>
        <th>کروندګر</th>
    </tr>
    @foreach($fields as $field)
    <tr>
        <td>{{ $field->name }}</td>
        <td>{{ $field->location }}</td>
        <td>{{ $field->area }}</td>
        <td>{{ $field->farmer->name ?? 'نه دی ټاکل شوی' }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>
