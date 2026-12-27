
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>د بزګر معلومات</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f7f1;
            padding: 30px;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0001;
        }
        h2 {
            color: #267344;
            text-align: center;
        }
        .info {
            background: #f5f8f5;
            padding: 15px;
            margin: 12px 0;
            border-radius: 6px;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 18px;
            background: #267344;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>د بزګر معلومات</h2>

        <div class="info">
            <strong>د بزګر نوم:</strong>
            د بزګر نوم به دلته ښکاره شي
        </div>

        <div class="info">
            <strong>د ټیلیفون شمېره:</strong>
            د ټیلیفون شمېره به دلته ښکاره شي
        </div>

        <div class="info">
            <strong>پته:</strong>
            د بزګر پته به دلته ښکاره شي
        </div>

        <a href="{{ route('farmers.index') }}">بېرته شاته</a>
    </div>
</body>
</html>
