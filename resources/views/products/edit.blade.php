@extends('layouts.app')

@section('content')
    <h2>Sửa Sản phẩm #{{ $product->id }}</h2>
    
    <form action="{{ route('products.update', $product->id) }}" method="post" style="max-width: 400px;">
        @csrf
        @method('PUT')
        
        <!-- Sử dụng lại component x-input và đổ dữ liệu cũ vào biến value -->
        <x-input name="name" label="Tên sản phẩm" value="{{ $product->name }}" />
        <x-input name="price" label="Giá bán" type="number" value="{{ $product->price }}" />
        <x-input name="stock" label="Tồn kho" type="number" value="{{ $product->stock }}" />
        
        <label style="display:block; margin:8px 0 4px">Danh mục</label>
        <select name="category_id" style="width: 100%; padding: 8px; border-radius:6px; border:1px solid #e5e7eb;">
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $cat)
                <!-- Lấy old() nếu người dùng nhập sai, hoặc lấy danh mục hiện tại của sản phẩm nếu vừa mở trang -->
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') 
            <div style="color:red; margin-top:4px">{{ $message }}</div> 
        @enderror
        
        <button type="submit" style="margin-top: 15px; padding: 8px 15px; background: #ffc107; border: none; border-radius: 4px; cursor: pointer;">Cập nhật sản phẩm</button>
    </form>
@endsection