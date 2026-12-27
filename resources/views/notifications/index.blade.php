
<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>خبرتیاوې</title>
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
            padding: 25px;
            border-radius: 10px;
        }
        .notification {
            padding: 15px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .unread {
            background: #e8f4ff;
        }
        button {
            background: #198754;
            color: white;
            border: 0;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        a {
            color: #0d6efd;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>د خبرتیاوو برخه</h2>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @forelse($notifications as $notification)

        <div class="notification {{ $notification->read_at ? '' : 'unread' }}">

            <p>{{ $notification->data['message'] ?? 'نوې خبرتیا' }}</p>

            <small>
                {{ $notification->created_at }}
            </small>

            @if(!$notification->read_at)
                <form method="POST"
                      action="{{ route('notifications.read', $notification->id) }}">
                    @csrf
                    <button type="submit">د لوستل شوې نښه</button>
                </form>
            @else
                <p style="color:green">لوستل شوې</p>
            @endif

        </div>

    @empty
        <p>اوس مهال خبرتیا نشته.</p>
    @endforelse

    <br>
    <a href="{{ route('dashboard') }}">ډشبورډ ته بېرته تګ</a>

</div>

</body>
</html>
