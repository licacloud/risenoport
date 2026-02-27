<?php

namespace App\Http\Controllers;

use App\Models\Decline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeclineController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ユーザーの辞退データを取得
        $decline = Decline::where('user_id', $user->id)->first();

        return view('decline.index', compact('user', 'decline'));
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'message' => 'nullable|string',
        ]);

        return view('decline.confirm', [
            'reason' => $request->reason,
            'message' => $request->message,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'reason' => 'required|string|max:255',
            'message' => 'nullable|string',
        ]);

        $exists = Decline::where('user_id', $user->id)->exists();
        if ($exists) {
            return redirect()->route('decline.index')->with('message', 'すでに辞退済みです。');
        }

        Decline::updateOrCreate(
            ['user_id' => $user->id], 
            [
                'reason' => $request->reason,
                'message' => $request->message,
                'status' => 'declined',
            ]
        );

       return view('decline.complete', [
            'success' => '内定辞退が完了しました。',
        ]);
    }
}
