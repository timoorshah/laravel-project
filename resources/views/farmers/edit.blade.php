
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>د کروندګر معلومات سمول</title>

    <style>
        body {
            font-family: Arial;
            background: #f0fdf4;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            background: green;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: gray;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>د کروندګر معلومات سمول 👨‍🌾</h2>

    @if($errors->any())
        <div style="color:red">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('farmers.update', $farmer->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>د کروندګر نوم</label>
        <input type="text"
               name="name"
               value="{{ old('name', $farmer->name) }}"
               required>

        <label>ټلیفون</label>
        <input type="text"
               name="phone"
               value="{{ old('phone', $farmer->phone) }}">

        <label>ایمیل</label>
        <input type="email"
               name="email"
               value="{{ old('email', $farmer->email) }}">

        <label>پته</label>
        <textarea name="address" rows="4">{{ old('address', $farmer->address) }}</textarea>

        <button type="submit">معلومات تازه کول</button>

        <a href="{{ route('farmers.index') }}" class="back">
            بېرته شاته
        </a>

    </form>

</div>

</body>
</html>
