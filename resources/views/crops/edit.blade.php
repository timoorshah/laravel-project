
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>د محصول معلومات سمول</title>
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
        input, select, textarea {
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
        .back { background: gray; }
    </style>
</head>
<body>

<div class="container">

    <h2>د محصول معلومات سمول 🌱</h2>

    @if($errors->any())
        <div style="color:red">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('crops.update', $crop->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>د محصول نوم</label>
        <input type="text" name="name"
               value="{{ old('name', $crop->name) }}" required>

        <label>د محصول ډول</label>
        <select name="type">
            <option value="">د محصول ډول انتخاب کړئ</option>
            @foreach(['حبوبات', 'جوار', 'وریجې', 'سبزیجات', 'نور'] as $type)
                <option value="{{ $type }}"
                    {{ old('type', $crop->type) == $type ? 'selected' : '' }}>
                    {{ $type }}
                </option>
            @endforeach
        </select>

        <label>فصل</label>
        <select name="season">
            <option value="">فصل انتخاب کړئ</option>
            @foreach(['پسرلی', 'اوړی', 'منی', 'ژمی'] as $season)
                <option value="{{ $season }}"
                    {{ old('season', $crop->season) == $season ? 'selected' : '' }}>
                    {{ $season }}
                </option>
            @endforeach
        </select>

        <label>تشریح</label>
        <textarea name="description" rows="4">{{ old('description', $crop->description) }}</textarea>

        <button type="submit">معلومات تازه کول</button>

        <a href="{{ route('crops.index') }}" class="back">بېرته شاته</a>
    </form>

</div>

</body>
</html>
