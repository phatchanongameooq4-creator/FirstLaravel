@extends('students.layout')

@section('content')
<h2 class="h5 mb-3">เพิ่มนักศึกษา</h2>
<div class="card card-body">
    <form action="{{ route('students.store') }}" method="POST">
        @include('students.form')
    </form>
</div>
@endsection
