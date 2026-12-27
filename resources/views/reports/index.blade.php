
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>د کرنې سیستم راپور</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: right;
            margin: 30px;
            background: #f5f5f5;
        }

        h1, h2 {
            color: #16803c;
        }

        .cards {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            flex: 1;
            text-align: center;
            border: 1px solid #ddd;
        }

        .card h3 {
            color: #16803c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: right;
        }

        th {
            background: #d9eadf;
        }

        .pdf-button {
            display: inline-block;
            background: green;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 25px;
        }
    </style>
</head>

<body>

<h1>د کرنې سیستم عمومي راپور</h1>

<a href="{{ route('reports.pdf') }}" class="pdf-button">
    PDF راپور ښکته کړه
</a>

<h2>عمومي معلومات</h2>

<div class="cards">
    <div class="card">
        <h3>ټول کروندګر</h3>
        <h2>{{ $totalFarmers }}</h2>
    </div>

    <div class="card">
        <h3>ټول محصولات</h3>
        <h2>{{ $totalCrops }}</h2>
    </div>

    <div class="card">
        <h3>ټولې ځمکې</h3>
        <h2>{{ $totalFields }}</h2>
    </div>
</div>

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
