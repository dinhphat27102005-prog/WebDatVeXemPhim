<div style="margin-bottom: 15px; font-size: 14px; color: #4b5563;">
    <a href="{{ url('/') }}" style="color: #2563eb; text-decoration: none;">Trang chủ</a>
    
    <!-- Nếu đang ở các trang liên quan đến articles -->
    @if(request()->routeIs('articles.*'))
        <span style="margin: 0 5px;">/</span>
        <a href="{{ route('articles.index') }}" style="color: #2563eb; text-decoration: none;">Bài viết</a>
    @endif

    <!-- Hiển thị đuôi tương ứng với từng hành động -->
    @if(request()->routeIs('articles.create'))
        <span style="margin: 0 5px;">/</span>
        <span>Thêm mới</span>
    @elseif(request()->routeIs('articles.edit'))
        <span style="margin: 0 5px;">/</span>
        <span>Chỉnh sửa</span>
    @elseif(request()->routeIs('articles.show'))
        <span style="margin: 0 5px;">/</span>
        <span>Chi tiết</span>
    @endif
</div>