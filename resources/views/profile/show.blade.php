<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์</title>
</head>
<body>
    <main>
        <h1>โปรไฟล์</h1>

        @if (session('status') === 'profile-updated')
            <p role="status">บันทึกโปรไฟล์เรียบร้อยแล้ว</p>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <label for="name">ชื่อ</label>
            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name">
            @error('name')
                <p>{{ $message }}</p>
            @enderror

            <label for="email">อีเมล</label>
            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required autocomplete="email">
            @error('email')
                <p>{{ $message }}</p>
            @enderror

            <button type="submit">บันทึก</button>
        </form>

        <p><a href="{{ route('home') }}">กลับหน้าแรก</a></p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">ออกจากระบบ</button>
        </form>
    </main>
</body>
</html>
