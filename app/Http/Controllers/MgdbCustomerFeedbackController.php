<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NhatKyHoatDong;

class MgdbCustomerFeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = session('FEEDBACK_LIST', [
            [
                'Name' => 'Lê Hoàng Long',
                'Email' => 'long.le@email.com',
                'Topic' => 'Chất lượng phòng chiếu',
                'Content' => 'Âm thanh phòng 1 rạp CGV Aeon Tân Phú rất sống động, ghế ngồi êm ái!',
                'CreatedAt' => '2025-11-20 14:30:00'
            ],
            [
                'Name' => 'Trần Thị Hương',
                'Email' => 'huong.tran@email.com',
                'Topic' => 'Dịch vụ hỗ trợ đặt vé',
                'Content' => 'Giao diện chọn ghế và đặt vé rất trực quan, thanh toán nhanh gọn.',
                'CreatedAt' => '2025-11-21 16:15:00'
            ]
        ]);

        return view('feedback.index', compact('feedbacks'));
    }

    public function submitFeedback(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'topic' => 'required|string|max:150',
            'content' => 'required|string'
        ]);

        $feedbacks = session('FEEDBACK_LIST', [
            [
                'Name' => 'Lê Hoàng Long',
                'Email' => 'long.le@email.com',
                'Topic' => 'Chất lượng phòng chiếu',
                'Content' => 'Âm thanh phòng 1 rạp CGV Aeon Tân Phú rất sống động, ghế ngồi êm ái!',
                'CreatedAt' => '2025-11-20 14:30:00'
            ],
            [
                'Name' => 'Trần Thị Hương',
                'Email' => 'huong.tran@email.com',
                'Topic' => 'Dịch vụ hỗ trợ đặt vé',
                'Content' => 'Giao diện chọn ghế và đặt vé rất trực quan, thanh toán nhanh gọn.',
                'CreatedAt' => '2025-11-21 16:15:00'
            ]
        ]);

        $newFeedback = [
            'Name' => $request->input('name'),
            'Email' => $request->input('email'),
            'Topic' => $request->input('topic'),
            'Content' => $request->input('content'),
            'CreatedAt' => now()->format('Y-m-d H:i:s')
        ];

        array_unshift($feedbacks, $newFeedback);
        session(['FEEDBACK_LIST' => $feedbacks]);

        NhatKyHoatDong::ghiLog('FEEDBACK_SUBMIT', "Gửi phản hồi từ {$request->input('name')} ({$request->input('topic')})", 'SUCCESS', 'CustomerFeedback', 'submitFeedback');

        return redirect()->route('feedback.index')
            ->with('success', 'Cảm ơn bạn đã gửi ý kiến đóng góp! Chúng tôi sẽ phản hồi sớm nhất qua email.');
    }
}
