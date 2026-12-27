
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>د کرنیزو محصولاتو مدیریت</title>
    <style>
        body {
            font-family: Arial;
            background: #f0fdf4;
            padding: 30px;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: right;
        }
        th { background: #dcfce7; }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            border: 0;
            cursor: pointer;
        }
        .add { background: green; }
        .edit { background: #2563eb; }
        .delete { background: #dc2626; }
        .search {
            padding: 10px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .search-btn { background: #15803d; }
        .clear { background: #64748b; }
    </style>
</head>
<body>
<div class="container">

    <h1>د کرنیزو محصولاتو مدیریت 🌱</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a class="btn add" href="{{ route('crops.create') }}">
        + نوی محصول اضافه کول
    </a>

    <h3>د محصولاتو لټون</h3>

    <form action="{{ route('crops.index') }}" method="GET">
        <input
            class="search"
            type="text"
            name="search"
            placeholder="نوم، ډول یا فصل ولټوئ..."
            value="{{ $search ?? '' }}"
        >

        <button class="btn search-btn" type="submit">
            لټون
        </button>

        <a class="btn clear" href="{{ route('crops.index') }}">
            پاکول
        </a>
    </form>

    <table>
        <thead>
            <tr>
                <th>شمېره</th>
                <th>نوم</th>
                <th>ډول</th>
                <th>فصل</th>
                <th>تشریح</th>
                <th>عملیات</th>
            </tr>
        </thead>

        <tbody>
            @forelse($crops as $crop)
                <tr>
                    <td>{{ $crops->firstItem() + $loop->index }}</td>
                    <td>{{ $crop->name }}</td>
                    <td>{{ $crop->type ?? '—' }}</td>
                    <td>{{ $crop->season ?? '—' }}</td>
                    <td>{{ $crop->description ?? '—' }}</td>
                    <td>
                        <a class="btn edit"
                           href="{{ route('crops.edit', $crop->id) }}">
                            سمون
                        </a>

                        <form action="{{ route('crops.destroy', $crop->id) }}"
                              method="POST"
                              style="display:inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn delete" type="submit"
                                onclick="return confirm('ایا دا محصول حذف کړئ؟')">
                                حذف
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center">
                        هېڅ محصول ونه موندل شو.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    {{ $crops->links() }}

    <br>
    <a href="{{ url('/agriculture') }}">بېرته د کرنې کورپاڼې ته</a>

</div>
</body>
</html>
