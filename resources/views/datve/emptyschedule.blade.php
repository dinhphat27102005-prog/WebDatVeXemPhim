@extends('layouts.app')

@section('title', 'Chưa Có Suất Chiếu - ' . $phim->TenPhim)

@section('content')
    <div class="text-center py-5 my-5 rounded" style="background-color: #101438; border: 1px solid #1a2050;">
        <i class="fas fa-calendar-times fa-4x text-warning mb-3"></i>
        <h3 class="font-weight-bold text-white mb-2">Phim "{{ $phim->TenPhim }}" Hiện Chưa Có Suất Chiếu</h3>
        <p class="text-muted mb-4">Các suất chiếu mới đang được cập nhật liên tục. Vui lòng quay lại sau hoặc chọn phim khác.</p>
        <a href="{{ route('home.phimdangchieu') }}" class="btn btn-warning px-4 py-2 font-weight-bold">
            <i class="fas fa-film mr-2"></i> XEM DANH SÁCH PHIM ĐANG CHIẾU
        </a>
    </div>
@endsection
