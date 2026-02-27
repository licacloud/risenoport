<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CompanySchedule;
use App\Enums\InterviewMethod;
use App\Mail\CompanyScheduleMail;
use Illuminate\Support\Facades\Mail;

class CompanyScheduleController extends Controller
{
    /**
     * 会社のスケジュール調整フォームまたはリストを表示する
     */
    public function index()
    {
        $user = Auth::user();

        $schedules = CompanySchedule::where('user_id', $user->id)->orderBy('date')->get();

        return view('company_schedule.index', compact('schedules'));
    }

    /**
     * 保存する前に入力データを確認してください
     */

    public function confirm(Request $request)
    {
        $dates = [];

        for ($i = 1; $i <= 2; $i++) {
            $date = $request->input("date{$i}");
            if ($date) { 
                $methods = $request->input("method{$i}", []);
                if (!is_array($methods)) {
                    $methods = [$methods];
                }

                $dates[] = [
                    'date' => $date,
                    'start_time' => sprintf('%02d:%02d', $request->input("start_hour{$i}"), $request->input("start_minute{$i}")),
                    'end_time'   => sprintf('%02d:%02d', $request->input("end_hour{$i}"), $request->input("end_minute{$i}")),
                    'method'     => $methods,
                ];
            }
        }

        return view('company_schedule.confirm', compact('dates'));
    }

     /**
     * スケジュールをデータベースに保存する
     */

    public function store(Request $request)
    {
        $user = Auth::user();
        $allDates = $request->input('dates', []);
        $schedules = [];

        foreach ($allDates as $d_json) {
            $d = json_decode($d_json, true);

            $validated = validator($d, [
                'date' => 'required|date',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|after:start_time',
                'method' => ['required', 'array', function($attribute, $value, $fail) {
                    $valid = array_column(InterviewMethod::cases(), 'value');
                    foreach ($value as $m) {
                        if (!in_array($m, $valid)) {
                            $fail($m . ' is invalid.');
                        }
                    }
                }],
            ])->validate();

            $schedule = CompanySchedule::create([
                'user_id' => $user->id,
                'date' => $validated['date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'method' => $validated['method'], 
            ]);

            $schedules[] = $schedule;
        }

        // メール送信（まとめて1通にする場合）
        Mail::to($user->email)->send(new CompanyScheduleMail($schedules));

        return view('company_schedule.complete', [
            'success' => '面接希望を送信しました。メールも送信されました。',
        ]);
    }

}
