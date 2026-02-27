<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MypageController extends Controller
{
    /**
     * マイページ表示
     */
    public function index()
    {
        $user = Auth::user();
        $applications = $user->applications()->with(['applicable.company', 'selections'])->orderByDesc('id')->get();
        $offeredApplications = $applications->filter(function ($application) {
            return $application->selection?->status === \App\Enums\SelectionStatus::OFFER;
        })->values();
        $scheduleAdjustmentApplications = $applications->filter(function ($application) {
            return $application->selection->scheduled_interview_at && ! $application->selection->interviewed_at;
        })->values();
        $awaitingApplications = $applications->filter(function ($application) {
            return ! $application->selection->result && ! $application->selection->scheduled_interview_at;
        })->values();

        return view('mypage.index', compact('user', 'offeredApplications', 'scheduleAdjustmentApplications', 'awaitingApplications'));
    }
}
