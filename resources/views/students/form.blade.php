@csrf

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">รหัสนักศึกษา *</label>
    <input type="text" name="student_code" class="form-control"
           value="{{ old('student_code', $student->student_code ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">ชื่อ-นามสกุล *</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $student->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">อีเมล</label>
    <input type="email" name="email" class="form-control"
           value="{{ old('email', $student->email ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">เบอร์โทร</label>
    <input type="text" name="phone" class="form-control"
           value="{{ old('phone', $student->phone ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">สาขา</label>
    <input type="text" name="major" class="form-control"
           value="{{ old('major', $student->major ?? '') }}">
</div>

<button type="submit" class="btn btn-primary">บันทึก</button>
<a href="{{ route('students.index') }}" class="btn btn-secondary">ยกเลิก</a>
