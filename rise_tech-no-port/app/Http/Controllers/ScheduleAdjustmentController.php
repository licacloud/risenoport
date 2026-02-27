<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScheduleAdjustment;
use Illuminate\Support\Facades\Auth;
use App\Mail\ScheduleAdjustmentMail;
use Illuminate\Support\Facades\Mail;
use App\Enums\ScheduleAdjustmentStatus;
use Illuminate\Support\Facades\Gate;

class ScheduleAdjustmentController extends Controller
{
    public function form()
    {
        return view('schedule_adjustment.form');
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'selected_date' => 'nullable|string',
            'reschedule' => 'nullable|string',
            'status' => 'required|string', 
        ]);

        $data = $request->all();

        return view('schedule_adjustment.confirm', compact('data'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (Gate::denies('submit-schedule-adjustment')) {
            abort(403, 'あなたはスケジュール調整を提出する権限がありません。');
        }

        $this->authorize('submit', ScheduleAdjustment::class);

        $request->validate([
            'selected_date' => 'nullable|string',
            'reschedule' => 'nullable|string',
            'status' => 'required|string', 
        ]);

        $status = $request->status === 'decline' 
          ? ScheduleAdjustmentStatus::DECLINE->value 
          : ScheduleAdjustmentStatus::SUBMIT->value;

        $adjustment = ScheduleAdjustment::create([
            'user_id' => $user->id,
            'selected_date' => $request->selected_date,
            'reschedule' => $request->reschedule,
            'status' => $status,
        ]);

        Mail::to($user->email)->send(new ScheduleAdjustmentMail($adjustment));

        return view('schedule_adjustment.complete', [
            'success' => '調整が正常に保存されました',
        ]);
    }
}
