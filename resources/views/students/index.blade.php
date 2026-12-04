@extends('layouts.app')

@section('content')
    <h2>Danh sách sinh viên và các môn học đã đăng ký</h2>
    <table>
        <tr>
            <th>STT</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>Môn học</th>
        </tr>
        @foreach($students as $s)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->email }}</td>
            <td>
                <!-- Vòng lặp hiển thị các môn học của từng sinh viên -->
                @foreach($s->courses as $c)
                    <span>{{ $c->title }}</span>@if(!$loop->last), @endif
                @endforeach
            </td>
        </tr>
        @endforeach
    </table>
@endsection