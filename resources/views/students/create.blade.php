@extends('layouts.app')

@section('title', 'Thêm sinh viên mới')

@section('content')
<h2>Thêm sinh viên mới</h2>

<!-- Form gửi dữ liệu qua phương thức POST -->
<form action="{{ url('/students') }}" method="POST" style="max-width: 400px;">
    <!-- Khai báo CSRF token (bắt buộc trong Laravel) -->
    @csrf

    <div style="margin-bottom: 15px;">
        <label>Họ tên (*):</label><br>
        <input type="text" name="name" value="{{ old('name') }}" style="width: 100%; padding: 5px;">
        @error('name')
            <span style="color: red; font-size: 13px;">{{ $message }}</span>
        @enderror
    </div>

    <div style="margin-bottom: 15px;">
        <label>Email (*):</label><br>
        <input type="email" name="email" value="{{ old('email') }}" style="width: 100%; padding: 5px;">
        @error('email')
            <span style="color: red; font-size: 13px;">{{ $message }}</span>
        @enderror
    </div>

    <div style="margin-bottom: 15px;">
        <label>Tuổi:</label><br>
        <input type="number" name="age" value="{{ old('age') }}" style="width: 100%; padding: 5px;">
        @error('age')
            <span style="color: red; font-size: 13px;">{{ $message }}</span>
        @enderror
    </div>

    <div style="margin-bottom: 15px;">
        <label>Giới tính:</label><br>
        <select name="gender" style="width: 100%; padding: 5px;">
            <option value="">-- Chọn giới tính --</option>
            <option value="male" @selected(old('gender') == 'male')>Nam</option>
            <option value="female" @selected(old('gender') == 'female')>Nữ</option>
        </select>
        @error('gender')
            <span style="color: red; font-size: 13px;">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit" style="padding: 8px 15px;">Lưu sinh viên</button>
</form>
@endsection