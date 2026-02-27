<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Acceptance;
use App\Models\Decline;
use App\Models\HelloWorkJob;
use App\Mail\AcceptanceMail;
use Illuminate\Support\Facades\Mail;

class AcceptanceController extends Controller
{

    public function form()
    {
        $user = Auth::user();

        // 既に承諾しているか確認
        $acceptance = Acceptance::where('user_id', $user->id)->first();
        $decline = Decline::where('user_id', $user->id)->first();

        $job = HelloWorkJob::first();

        return view('acceptance.show_offer', compact('user', 'acceptance', 'decline', 'job'));
    }

     public function confirm()
    {

        return view('acceptance.confirm');
    }

    public function store()
    {
        $user = Auth::user();

        // 既に承諾していないか確認
        $exists = Acceptance::where('user_id', $user->id)->exists();
        if ($exists) {
            return redirect()->route('acceptance.form')->with('message', 'すでに承諾済みです。');
        }

        $acceptance = Acceptance::create([
            'user_id' => $user->id,
            'status' => 'accepted',
        ]);

        Mail::to($user->email)->send(new AcceptanceMail($acceptance));

        return view('acceptance.complete', [
            'success' => '内定を承諾しました。',
        ]);
    }
}
