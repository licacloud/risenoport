<?php

namespace App\Http\Controllers;

use App\Mail\SubscriptionCancelled;
use App\Models\Cancellation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class SubscriptionController extends Controller
{
    /**
     * 退会詳細画面
     */
    public function cancel()
    {
        $user = Auth::user();

        return view('cancel_subscription.cancel', compact('user'));
    }

    /**
     * 退会確認画面
     */
    public function confirm(Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'message' => 'nullable|string',
        ]);

        return view('cancel_subscription.confirm',
            [
                'reason' => $request->input('reason'),
                'message' => $request->input('message'),
            ]);
    }

    /**
     * 退会処理
     */
    public function store(Request $request)
    {

        $user = Auth::user();

        $request->validate([
            'reason' => 'required|string|max:255',
            'message' => 'nullable|string',
        ]);

        Cancellation::create([
            'user_id' => $user->id,
            'reason' => $request->reason,
            'message' => $request->message,
        ]);

        // ユーザーにキャンセルメールを送信する
        Mail::to($user->email)->send(new SubscriptionCancelled($user, $request->reason, $request->message));

        // アカウント無効化
        $user->update(['is_active' => false]);

        Auth::logout();

        return view('cancel_subscription.complete', [
            'success' => '退会処理が完了しました。ご利用ありがとうございました！',
        ]);
    }
}
