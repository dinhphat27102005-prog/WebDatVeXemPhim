@extends('layouts.app')

@section('content')
    <h2>Danh sách sản phẩm</h2>

    <!-- Hiển thị thông báo thành công khi Thêm/Sửa -->
    @if(session('success'))
        <div style="background-color: #d1e7dd; color: #0f5132; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Nút thêm sản phẩm mới -->
    <div style="margin-bottom: 15px;">
        <a href="{{ route('products.create') }}" style="background: #0d6efd; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px;">+ Thêm sản phẩm</a>
    </div>

    <table>
        <tr>
            <th>Tên</th>
            <th>Giá</th>
            <th>Tồn kho</th> 
            <th>Danh mục</th>
            <th>Hành động</th> <!-- Bổ sung tiêu đề cột Hành động -->
        </tr>
        @foreach($products as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price) }} đ</td>
            <td>{{ $p->stock }}</td> 
            <td>{{ $p->category->name }}</td>
            <td>
                <!-- Nút Sửa dẫn đến form edit -->
                <a href="{{ route('products.edit', $p->id) }}" style="color: blue; text-decoration: none;">Sửa</a>
            </td>
        </tr>
        @endforeach
    </table>
    
    <div style="margin-top: 15px;">
        {{ $products->links() }}
    </div>
@endsection