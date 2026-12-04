@extends('layouts.app')
@section('title', 'Tạo bài viết')

@section('content')
    <div class="form-container">
        <h2>Tạo bài viết</h2>
        <x-alert type="warning" title="Lưu ý">Dữ liệu hiện chỉ mô phỏng (chưa lưu DB).</x-alert>

        <form action="{{ route('articles.store') }}" method="post">
            @csrf
            <x-input name="title" label="Tiêu đề" />
            
            <label style="display:block; margin:8px 0 4px">Nội dung</label>
            <textarea name="body" rows="6" style="width: 100%; padding: 8px; border:1px solid #e5e7eb; border-radius: 6px">{{ old('body') }}</textarea>
            @error('body')
                <div style="color:#991B1B; margin-top:4px">{{ $message }}</div>
            @enderror
            
            <!-- Sử dụng Component x-button -->
            <div style="margin-top: 15px;">
                <x-button variant="primary">Lưu bài viết</x-button>
            </div>
        </form>
    </div>

    <!-- Chèn CSS riêng biệt chỉ chạy ở trang này -->
    @push('styles')
        <style>
            .form-container { background: #f9fafb; padding: 20px; border-radius: 8px; border: 1px dashed #d1d5db; }
        </style>
    @endpush
@endsection