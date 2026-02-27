<?php

use App\Http\Controllers\AcceptanceController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\HelloWorkJobController;
use App\Http\Controllers\JobinsJobController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TopController;
use App\Http\Controllers\WorkController;
use App\Http\Controllers\WorkHistoryController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\DeclineController;
use App\Http\Controllers\ScheduleAdjustmentController;
use App\Http\Controllers\CompanyScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TopController::class, 'index'])->name('index');

Route::get('/works', [WorkController::class, 'index'])->name('works.index');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/mypage', [MypageController::class, 'index'])->name('mypage');

    // 応募詳細
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])
        ->name('applications.show')->can('view', 'application');
    Route::post('/applications/{application}/confirm-interview', [ApplicationController::class, 'confirmInterview'])
        ->name('applications.confirmInterview')->can('update', 'application');

    // 求人詳細
    Route::get('/hello_work_jobs/{job}', [HelloWorkJobController::class, 'show'])->name('hello_work_job.show');
    Route::post('/hello_work_jobs/{job}/apply', [HelloWorkJobController::class, 'apply'])->name('hello_work_job.apply');
    Route::get('/jobins_job/{job}', [JobinsJobController::class, 'show'])->name('jobins_job.show');
    Route::post('/jobins_job/{job}/apply', [JobinsJobController::class, 'apply'])->name('jobins_job.apply');

    // 履歴書（プロフィール＋経歴）編集・更新
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/preview', [ProfileController::class, 'preview'])->name('profile.preview');
    Route::get('/profile/download', [ProfileController::class, 'download'])->name('profile.download');
    Route::get('/profile/raw-preview', [ProfileController::class, 'rawPreview'])->name('profile.rawPreview');

    // 履歴書 一時保存
    Route::post('/profile/draft/save', [ProfileController::class, 'save'])->name('profile.draft.save');

    // 職務経歴書 編集・更新
    Route::get('/work-history/edit', [WorkHistoryController::class, 'edit'])->name('work_history.edit');
    Route::post('/work-history/update', [WorkHistoryController::class, 'update'])->name('work_history.update');
    Route::get('/work-history/preview', [WorkHistoryController::class, 'preview'])->name('work_history.preview');
    Route::get('/work-history/download', [WorkHistoryController::class, 'download'])->name('work_history.download');
    Route::get('/work-history/raw-preview', [WorkHistoryController::class, 'rawPreview'])->name('work_history.rawPreview');

    // 職務経歴書 一時保存
    Route::post('/work-history/draft/save', [WorkHistoryController::class, 'save'])->name('work-history.draft.save');

    // アカウント設定
    Route::get('/account/edit', [AccountController::class, 'edit'])->name('account.edit');
    Route::post('/account/confirm', [AccountController::class, 'confirm'])->name('account.confirm');
    Route::post('/account/update', [AccountController::class, 'update'])->name('account.update');

    // 書類 アップロード
    Route::get('/profile/file', [ProfileController::class, 'file'])->name('profile.file');
    Route::post('/profile/confirm', [ProfileController::class, 'confirm'])->name('profile.confirm');
    Route::post('/profile/upload', [ProfileController::class, 'upload'])->name('profile.upload');

    // 退会
    Route::get('/cancel-subscription', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    Route::post('/cancel-subscription/confirm', [SubscriptionController::class, 'confirm'])->name('cancel_subscription.confirm');
    Route::post('/cancel-subscription/store', [SubscriptionController::class, 'store'])->name('cancel_subscription.store');

    // 辞退
    Route::get('/decline', [DeclineController::class, 'index'])->name('decline.index');
    Route::post('/decline/confirm', [declineController::class, 'confirm'])->name('decline.confirm');
    Route::post('/decline/store', [DeclineController::class, 'store'])->name('decline.store');

    // 内定承諾書
    Route::get('/acceptance', [AcceptanceController::class, 'form'])->name('acceptance.form');
    Route::post('/acceptance/confirm', [AcceptanceController::class, 'confirm'])->name('acceptance.confirm');
    Route::post('/acceptance/store', [AcceptanceController::class, 'store'])->name('acceptance.store');

    // 企業から日程調整
    Route::get('/schedule-adjustment', [ScheduleAdjustmentController::class, 'form'])->name('schedule_adjustment.form');
    Route::post('/schedule-adjustment/confirm', [ScheduleAdjustmentController::class, 'confirm'])->name('schedule_adjustment.confirm');
    Route::post('/schedule-adjustment/store', [ScheduleAdjustmentController::class, 'store'])->name('schedule_adjustment.store');

    // 求職者から日程調整
    Route::get('/company/schedule-adjustment', [CompanyScheduleController::class, 'index'])->name('company.schedule_adjustment.index');
    Route::post('/company/schedule-adjustment/confirm', [CompanyScheduleController::class, 'confirm'])->name('company.schedule_adjustment.confirm');
    Route::post('/company/schedule-adjustment/store', [CompanyScheduleController::class, 'store'])->name('company.schedule_adjustment.store');

});
