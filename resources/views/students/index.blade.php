@extends('students.layout')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h5 mb-0">รายชื่อนักศึกษา</h2>
        <a href="{{ route('students.create') }}" class="btn btn-primary">เพิ่มนักศึกษา</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th scope="col">รหัสนักศึกษา</th>
                        <th scope="col">ชื่อ-นามสกุล</th>
                        <th scope="col">อีเมล</th>
                        <th scope="col">เบอร์โทร</th>
                        <th scope="col">สาขา</th>
                        <th scope="col">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $student->student_code }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email ?: '-' }}</td>
                            <td>{{ $student->phone ?: '-' }}</td>
                            <td>{{ $student->major ?: '-' }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-primary">แก้ไข</a>
                                <form class="d-inline" method="POST" action="{{ route('students.destroy', $student) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">ลบ</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">ยังไม่มีข้อมูลนักศึกษา</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $students->links() }}</div>
@endsection