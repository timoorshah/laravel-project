
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نوی کرنیز محصول</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #00000010;
        }

        h1 {
            color: #166534;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 16px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            background: #15803d;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #166534;
            text-decoration: none;
        }

        .error {
            color: red;
            margin-top: 5px;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>نوی کرنیز محصول اضافه کول 🌱</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('crops.store') }}" method="POST">
        @csrf

        <label>د محصول نوم</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="لکه غنم یا جوار" required>

        <label>د محصول ډول</label>
        <select name="type">
            <option value="">د محصول ډول انتخاب کړئ</option>
            <option value="حبوبات">حبوبات</option>
            <option value="سبزيجات">سبزیجات</option>
            <option value="میوې">میوې</option>
            <option value="نور">نور</option>
        </select>

        <label>د کرلو فصل</label>
        <select name="season">
            <option value="">فصل انتخاب کړئ</option>
            <option value="پسرلی">پسرلی</option>
            <option value="اوړی">اوړی</option>
            <option value="منی">منی</option>
            <option value="ژمی">ژمی</option>
        </select>

        <label>تشریح</label>
        <textarea name="description" rows="4"
            placeholder="د محصول په اړه معلومات">{{ old('description') }}</textarea>

        <button type="submit">محصول اضافه کول</button>
    </form>

    <a class="back" href="{{ route('crops.index') }}">
        بېرته د محصولاتو پاڼې ته
    </a>

</div>
</body>
</html>
