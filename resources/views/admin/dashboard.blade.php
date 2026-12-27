
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }
        a {
            display: inline-block;
            background: #198754;
            color: white;
            padding: 12px 20px;
            margin: 10px;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>د مدیر ډشبورډ</h1>

    <p>ښه راغلاست، {{ auth()->user()->name }}</p>

    <h3>د مدیریت برخې</h3>

    <a href="{{ route('notifications.index') }}">
        د خبرتیاوو کتنه
    </a>

    <a href="{{ route('farmers.index') }}">
        کروندګر
    </a>

    <a href="{{ route('crops.index') }}">
        محصولات
    </a>

    <a href="{{ route('fields.index') }}">
        ځمکې
    </a>

    <a href="{{ route('dashboard') }}">
        اصلي ډشبورډ
    </a>

</div>

</body>
</html>
