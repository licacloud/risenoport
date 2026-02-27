<?php

namespace App\Http\Controllers;

use App\Enums\SelectionStatus;
use App\Mail\HelloWorkJobApplication;
use App\Models\HelloWorkJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class HelloWorkJobController extends Controller
{
    /**
     * 求人詳細画面
     */
    public function show(HelloWorkJob $job): View
    {
        $job->load('company.city');

        return view('hello_work_job.show', compact('job'));
    }

    /**
     * 求人応募処理
     */
    public function apply(Request $request, HelloWorkJob $job)
    {
        $user = Auth::user();

        // すでに応募済みなら何もしない
        if ($user->applications()->where('applicable_id', $job->id)->where('applicable_type', HelloWorkJob::class)->exists()) {
            return redirect()->route('hello_work_job.show', $job)->with('error', 'すでに応募済みです');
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

        Mail::to($user->email)->send(new HelloWorkJobApplication($user, $job));

        return redirect()->route('hello_work_job.show', $job)->with('success', '応募が完了しました');
    }
}
