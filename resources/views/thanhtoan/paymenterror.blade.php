@extends('layouts.app')

@section('title', 'Lỗi Giao Dịch')

@section('content')
    <div class="text-center py-5 my-5 rounded" style="background-color: #101438; border: 1px solid #ff4444; max-width: 650px; margin: 40px auto; padding: 40px;">
        <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
        <h3 class="font-weight-bold text-white mb-3">GIAO DỊCH KHÔNG THÀNH CÔNG</h3>
        <p class="text-muted mb-4">{{ $error ?? 'Đã có lỗi phát sinh trong quá trình xử lý đơn hàng.' }}</p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ route('home.phimdangchieu') }}" class="btn btn-warning px-4 py-2 font-weight-bold mr-2">
                <i class="fas fa-home mr-1"></i> Trang chủ
            </a>
            <a href="{{ $retryUrl ?? 'javascript:history.back()' }}" class="btn btn-outline-light px-4 py-2 font-weight-bold">
                <i class="fas fa-undo mr-1"></i> Thử lại
            </a>
        </div>
    </div>
@endsection
