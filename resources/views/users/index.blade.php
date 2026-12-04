@extends('layouts.app')

@section('content')
    <h2>Danh sách Người dùng và Hồ sơ (One to One)</h2>
    <table>
        <tr>
            <th>Họ tên</th>
            <th>Email</th>
            <th>Địa chỉ</th>
            <th>Số điện thoại</th>
        </tr>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <!-- Kiểm tra xem user có profile hay không rồi mới in ra -->
            <td>{{ $u->profile ? $u->profile->address : 'Chưa cập nhật' }}</td>
            <td>{{ $u->profile ? $u->profile->phone : 'Chưa cập nhật' }}</td>
        </tr>
        @endforeach
    </table>
@endsection