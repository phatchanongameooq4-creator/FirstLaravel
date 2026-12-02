@extends('students.layout')

@section('content')
<h2 class="h5 mb-3">แก้ไขข้อมูลนักศึกษา</h2>
<div class="card card-body">
    <form action="{{ route('students.update', $student) }}" method="POST">
        @method('PUT')
        @include('students.form')
    </form>
</div>
@endsection
