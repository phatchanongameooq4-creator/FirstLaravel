<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ระบบจัดการนักศึกษา</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="h3 mb-4">ระบบจัดการนักศึกษา</h1>

    <nav class="mb-4" aria-label="เมนูหลัก">
        <a href="{{ route('students.index') }}">นักศึกษา</a>
        @guest
            <a class="ms-3" href="{{ route('login') }}">เข้าสู่ระบบ</a>
            <a class="ms-3" href="{{ route('register') }}">สมัครสมาชิก</a>
        @else
            <a class="ms-3" href="{{ route('profile') }}">โปรไฟล์</a>
            <form class="d-inline ms-3" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-link p-0" type="submit">ออกจากระบบ</button>
            </form>
        @endguest
    </nav>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
