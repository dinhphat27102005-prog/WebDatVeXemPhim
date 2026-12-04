@extends('layouts.app')

@section('content')
    <h2>Thêm Sản phẩm mới</h2>
    <form action="{{ route('products.store') }}" method="post" style="max-width: 400px;">
        @csrf
        <x-input name="name" label="Tên sản phẩm" />
        <x-input name="price" label="Giá bán" type="number" />
        <x-input name="stock" label="Tồn kho" type="number" />
        
        <label style="display:block; margin:8px 0 4px">Danh mục</label>
        <select name="category_id" style="width: 100%; padding: 8px; border-radius:6px; border:1px solid #e5e7eb;">
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        @error('category_id') <div style="color:red; margin-top:4px">{{ $message }}</div> @enderror
        
        <button type="submit" style="margin-top: 15px; padding: 8px 15px; background: #0d6efd; color: white; border: none; border-radius: 4px;">Lưu sản phẩm</button>
    </form>
@endsection