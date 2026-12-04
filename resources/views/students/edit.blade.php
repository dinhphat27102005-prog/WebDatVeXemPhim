@extends('layouts.app')

@section('title', 'Sửa thông tin sinh viên')

@section('content')
<h2>Sửa thông tin sinh viên</h2>

<form action="{{ url('/students/'.$student->id) }}" method="POST" style="max-width: 400px;">
    @csrf
    @method('PUT') <!-- Bắt buộc phải có để Laravel hiểu đây là lệnh cập nhật -->

    <div style="margin-bottom: 15px;">
        <label>Họ tên (*):</label><br>
        <input type="text" name="name" value="{{ old('name', $student->name) }}" style="width: 100%; padding: 5px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label>Lớp:</label><br>
        <input type="text" name="class_name" value="{{ old('class_name', $student->class_name) }}" style="width: 100%; padding: 5px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label>Email (*):</label><br>
        <input type="email" name="email" value="{{ old('email', $student->email) }}" style="width: 100%; padding: 5px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label>Tuổi:</label><br>
        <input type="number" name="age" value="{{ old('age', $student->age) }}" style="width: 100%; padding: 5px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label>Giới tính:</label><br>
        <select name="gender" style="width: 100%; padding: 5px;">
            <option value="male" @selected(old('gender', $student->gender) == 'male')>Nam</option>
            <option value="female" @selected(old('gender', $student->gender) == 'female')>Nữ</option>
        </select>
    </div>

    <button type="submit" style="padding: 8px 15px; background: #ffc107; border: none; cursor: pointer;">Cập nhật</button>
</form>
@endsection