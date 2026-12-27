
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نوې ځمکه ثبتول</title>
    <style>
        body { font-family: Arial; background: #f0fdf4; padding: 30px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; box-sizing: border-box; }
        button { background: green; color: white; padding: 12px 20px; border: none; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <h1>نوې کرنیزه ځمکه ثبتول 🌱</h1>

    @if($errors->any())
        <div style="color:red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('fields.store') }}" method="POST">
        @csrf

        <label>د ځمکې نوم:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>موقعیت:</label>
        <input type="text" name="location" value="{{ old('location') }}">

        <label>مساحت (جریب):</label>
        <input type="number" step="0.01" name="area" value="{{ old('area') }}">

        <label>کروندګر انتخاب کړه:</label>
        <select name="farmer_id">
            <option value="">کروندګر انتخاب کړه</option>
            @foreach($farmers as $farmer)
                <option value="{{ $farmer->id }}" {{ old('farmer_id') == $farmer->id ? 'selected' : '' }}>
                    {{ $farmer->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">ځمکه ثبت کړه</button>
    </form>

    <br>
    <a href="{{ route('fields.index') }}">بېرته د ځمکو جدول ته</a>
</div>
</body>
</html>
