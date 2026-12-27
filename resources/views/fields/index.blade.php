
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>د کرنیزو ځمکو مدیریت</title>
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
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
        }
        .add { background: green; }
        .edit { background: blue; }
        .delete { background: red; }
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

    <h1>د کرنیزو ځمکو مدیریت 🌱</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('fields.create') }}" class="btn add">
        + نوې ځمکه اضافه کول
    </a>

    <h3>د ځمکو لټون</h3>

    <form action="{{ route('fields.index') }}" method="GET">
        <input
            class="search"
            type="text"
            name="search"
            placeholder="د ځمکې نوم، موقعیت یا کروندګر ولټوئ..."
            value="{{ $search ?? '' }}"
        >

        <button type="submit" class="btn search-btn">لټون</button>

        <a href="{{ route('fields.index') }}" class="btn clear">پاکول</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>شمېره</th>
                <th>د ځمکې نوم</th>
                <th>موقعیت</th>
                <th>مساحت</th>
                <th>کروندګر</th>
                <th>عملیات</th>
            </tr>
        </thead>

        <tbody>
            @forelse($fields as $field)
                <tr>
                    <td>{{ $fields->firstItem() + $loop->index }}</td>
                    <td>{{ $field->name }}</td>
                    <td>{{ $field->location ?? '—' }}</td>
                    <td>{{ $field->area ?? '—' }}</td>
                    <td>{{ $field->farmer->name ?? '—' }}</td>
                    <td>
                        <a href="{{ route('fields.edit', $field->id) }}"
                           class="btn edit">سمون</a>

                        <form action="{{ route('fields.destroy', $field->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn delete"
                                onclick="return confirm('ایا دا ځمکه حذف کړئ؟')">
                                حذف
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        هېڅ ځمکه ونه موندل شوه.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    {{ $fields->links() }}

    <br>
    <a href="{{ url('/agriculture') }}">بېرته د کرنې کورپاڼې ته</a>

</div>
</body>
</html>
