<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแรก</title>
</head>
<body>
    <h1>สวัสดีไทยแลนด์</h1>

    @guest
        <p><a href="{{ route('login') }}">เข้าสู่ระบบ</a></p>
        <p><a href="{{ route('register') }}">สมัครสมาชิก</a></p>
    @else
        <p><a href="{{ route('profile') }}">โปรไฟล์ของฉัน</a></p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">ออกจากระบบ</button>
        </form>
    @endguest

    <p><a href="https://www.google.com" target="_blank" rel="noopener noreferrer">ค้นหาด้วย Google</a></p>
</body>
</html>