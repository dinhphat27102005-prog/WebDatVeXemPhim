@extends('layouts.app')

@section('title', 'Danh sách sinh viên (DB)')

@section('content')
<h2>Danh sách sinh viên – CSDL (Eloquent)</h2>

@if(session('success'))
    <div style="background-color: #d1e7dd; color: #0f5132; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
        {{ session('success') }}
    </div>
@endif

<div style="margin-bottom: 15px;">
    <a href="{{ url('/students/create') }}" style="background: #0d6efd; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;">+ Tạo mới sinh viên</a>
</div>

<!-- Form lọc theo giới tính -->
<form method="get" action="{{ url('/students/db') }}" style="margin-bottom: 12px">
    <label>Lọc giới tính: </label>
    <select name="gender" onchange="this.form.submit()">
        <option value="" @selected(empty($gender))>Tất cả</option>
        <option value="male" @selected(($gender ?? '') === 'male')>Nam</option>
        <option value="female" @selected(($gender ?? '') === 'female')>Nữ</option>
    </select>
</form>

<table>
    <thead>
        <tr>
            <th>STT</th>
            <th>Họ tên</th>
            <th>Lớp</th>
            <th>Tuổi</th>
            <th>Giới tính</th>
            <th>Email</th>
            <th>Nhãn tuổi</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $s)
        <tr>
            <td>{{ $loop->iteration + ($students->currentPage()-1)*$students->perPage() }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->class_name }}</td>
            <!-- Dùng directive @class để thêm class 'adult' nếu tuổi >= 18 -->
            <td @class(['adult' => ($s->age ?? 0) >= 18])>{{ $s->age }}</td>
            <td>{{ $s->gender }}</td>
            <td>{{ $s->email }}</td>
            <td>
                <!-- Gọi Blade Component và truyền biến age vào -->
                <x-badge :age="$s->age"/>
            </td>
            <td>
                <!-- Nút Sửa -->
                <a href="{{ url('/students/'.$s->id.'/edit') }}" style="color: blue; text-decoration: none; margin-right: 10px;">Sửa</a>
                
                <!-- Nút Xóa (dùng Form) -->
                <form action="{{ url('/students/'.$s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này không?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="color: red; background: none; border: none; cursor: pointer; text-decoration: underline; padding: 0; font-size: 16px;">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div style="margin-top:12px">
    {{ $students->links() }}
</div>
@endsection