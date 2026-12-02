<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
</head>
<body>
    <main>
        <h1>สมัครสมาชิก</h1>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <label for="name">ชื่อ</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name">
            @error('name')
                <p>{{ $message }}</p>
            @enderror

            <label for="email">อีเมล</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')
                <p>{{ $message }}</p>
            @enderror

            <label for="password">รหัสผ่าน</label>
            <input id="password" name="password" type="password" required autocomplete="new-password">
            @error('password')
                <p>{{ $message }}</p>
            @enderror

            <label for="password_confirmation">ยืนยันรหัสผ่าน</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">

            <button type="submit">สมัครสมาชิก</button>
        </form>

        <p><a href="{{ route('login') }}">มีบัญชีแล้ว? เข้าสู่ระบบ</a></p>
        <p><a href="{{ route('home') }}">กลับหน้าแรก</a></p>
    </main>
</body>
</html>
