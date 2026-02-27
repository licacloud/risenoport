<?php

namespace App\Http\Controllers;

use App\Mail\ScheduleConfirmed;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ApplicationController extends Controller
{
    /**
     * 応募詳細画面
     */
    public function show(Application $application)
    {
        $application->load(['applicable.company', 'selections']);

        return view('applications.show', compact('application'));
    }

    /**
     * 面接日時確定処理
     */
    public function confirmInterview(Request $request, Application $application)
    {
        $user = Auth::user();
        $selection = $application->selection;
        $selection->update(['interviewed_at' => $selection->scheduled_interview_at]);
        // 面接日時確定メール送信
        Mail::to($user->email)->send(new ScheduleConfirmed($user, $selection));

        return redirect()->route('applications.show', $application)->with('success', '面接日時を確定しました');
    }
}
