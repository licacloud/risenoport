<?php

namespace App\Http\Controllers;

use App\Enums\SelectionStatus;
use App\Mail\JobinsJobApplication;
use App\Models\JobinsJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class JobinsJobController extends Controller
{
    /**
     * 求人詳細画面
     */
    public function show(JobinsJob $job): View
    {
        return view('jobins_job.show', compact('job'));
    }

    /**
     * 求人応募処理
     */
    public function apply(Request $request, JobinsJob $job)
    {
        $user = Auth::user();

        // すでに応募済みなら何もしない
        if ($user->applications()->where('applicable_id', $job->id)->where('applicable_type', JobinsJob::class)->exists()) {
            return redirect()->route('jobins_job.show', $job)->with('error', 'すでに応募済みです');
        }

        DB::transaction(function () use ($user, $job) {
            // 応募情報を初期登録
            $application = $job->applications()->firstOrCreate([
                'user_id' => $user->id,
            ]);
            // 選考情報（書類選考）を初期登録
            $application->selections()->firstOrCreate([
                'status' => SelectionStatus::DOCUMENT_SCREENING,
            ]);
        });

        Mail::to($user->email)->send(new JobinsJobApplication($user, $job));

        return redirect()->route('jobins_job.show', $job)->with('success', '応募が完了しました');
    }
}
