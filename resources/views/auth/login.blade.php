<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
</head>
<body>
    <main>
        <h1>เข้าสู่ระบบ</h1>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label for="email">อีเมล</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')
                <p>{{ $message }}</p>
            @enderror

            <label for="password">รหัสผ่าน</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            @error('password')
                <p>{{ $message }}</p>
            @enderror

            <label>
                <input name="remember" type="checkbox" value="1">
                จดจำฉัน
            </label>

            <button type="submit">เข้าสู่ระบบ</button>
        </form>

        <p><a href="{{ route('register') }}">ยังไม่มีบัญชี? สมัครสมาชิก</a></p>
        <p><a href="{{ route('home') }}">กลับหน้าแรก</a></p>
    </main>
</body>
</html>
