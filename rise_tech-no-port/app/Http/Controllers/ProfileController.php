<?php

namespace App\Http\Controllers;

use App\Enums\CareerType;
use App\Models\Profile;
use App\Models\ProfileFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;
use App\Models\ProfileDraft;

class ProfileController extends Controller
{
    /**
     * 履歴書編集画面
     */
    public function edit()
    {
        $user = Auth::user();
        $profile = Profile::firstOrNew(['user_id' => $user->id]);
        $careers = $profile->careers()->orderBy('target_date')->get();

        return view('profile.edit', compact('profile', 'careers'));
    }

    /**
     * 履歴書更新処理
     */
    public function update(Request $request)
    {
        DB::transaction(function () use ($request) {
            $user = Auth::user();
            $profile = Profile::firstOrNew(['user_id' => $user->id]);
            $profile->fill($request->except('careers'));
            $profile->save();

            // careersの再登録
            $careers = $request->input('careers', []);
            $profile->careers()->delete();
            $careers = array_filter($careers, fn ($item) => ! empty($item['target_date']) && ! empty($item['body']));
            $profile->careers()->createMany(
                array_filter($careers, fn ($item) => ! empty($item['target_date']) && ! empty($item['body']))
            );
        });

        return redirect()->route('profile.edit')->with('success', '履歴書を更新しました');
    }

    /**
     * 履歴書ダウンロード
     */
    public function download()
    {
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'fontDir' => [resource_path('fonts')],
            'fontdata' => ['ipa' => ['R' => 'ipaexm.ttf']],
            'default_font' => 'ipa',
            'mode' => 'ja',
        ]);
        $html = $this->rawPreview()->render();
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('履歴書.pdf', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="履歴書.pdf"',
        ]);
    }

    /**
     * 職務経歴書プレビュー画面
     */
    public function preview()
    {
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'fontDir' => [resource_path('fonts')],
            'fontdata' => ['ipa' => ['R' => 'ipaexm.ttf']],
            'default_font' => 'ipa',
            'mode' => 'ja',
        ]);
        $html = $this->rawPreview()->render();
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="profile_preview.pdf"',
        ]);
    }

    /**
     * 履歴書プレビューHTML生成
     */
    public function rawPreview()
    {
        $user = Auth::user();
        $profile = Profile::firstOrNew(['user_id' => $user->id]);

        // 学歴・職歴をまとめて表示用に整形
        $careers = collect();
        if ($profile->careers()->where('type', CareerType::EDUCATION->value)->exists()) {
            $careers = collect();
            $careers->push([
                'year' => '',
                'month' => '',
                'body' => '学　歴',
            ]);
            $educationCareers = $profile->careers()->where('type', CareerType::EDUCATION->value)->orderBy('target_date')->get();
            foreach ($educationCareers as $educationCareer) {
                $careers->push([
                    'year' => date('Y', strtotime($educationCareer->target_date)),
                    'month' => date('m', strtotime($educationCareer->target_date)),
                    'body' => $educationCareer->body,
                ]);
            }
        }
        if ($profile->careers()->where('type', CareerType::WORK->value)->exists()) {
            if ($careers->isNotEmpty()) {
                $careers->push([
                    'year' => '',
                    'month' => '',
                    'body' => '',
                ]);
            }
            $careers->push([
                'year' => '',
                'month' => '',
                'body' => '職　歴',
            ]);
            $workCareers = $profile->careers()->where('type', CareerType::WORK->value)->orderBy('target_date')->get();
            foreach ($workCareers as $workCareer) {
                $careers->push([
                    'year' => date('Y', strtotime($workCareer->target_date)),
                    'month' => date('m', strtotime($workCareer->target_date)),
                    'body' => $workCareer->body,
                ]);
            }
        }

        // 資格
        $licenseCareers = $profile->careers()->where('type', CareerType::LICENSE->value)->orderBy('target_date')->get()
            ->map(fn ($item) => [
                'year' => date('Y', strtotime($item->target_date)),
                'month' => date('m', strtotime($item->target_date)),
                'body' => $item->body,
            ]);

        return view('profile.raw_preview', compact('profile', 'careers', 'licenseCareers'));
    }

    /**
     * 書類アップロード
     */
    public function file()
    {
        $user = Auth::user();

        return view('profile.file', compact('user'));
    }

    /**
     * S3に書類アップロード確認
     */
    public function confirm(Request $request)
    {
        // バリデーション
        $request->validate([
            'resume' => 'nullable|file|max:10240|mimes:pdf,doc,docx,xlsx,txt',
            'job_history' => 'nullable|file|max:10240|mimes:pdf,doc,docx,xlsx,txt',
            'portfolio' => 'nullable|file|max:10240|mimes:pdf,doc,docx,xlsx,txt',
            'notes' => 'nullable|string|max:1000',
            'portfolio_url' => 'nullable|url',
        ]);

        $tmpFiles = [];

        foreach (['resume', 'job_history', 'portfolio'] as $type) {
            if ($request->hasFile($type)) {
                $file = $request->file($type);

                // ファイルをローカルの一時フォルダに保存する
                $filename = uniqid().'_'.$file->getClientOriginalName();
                $tmpPath = $file->storeAs('profile_tmp', $filename, 'local');

                $tmpFiles[$type] = [
                    'tmp_path' => $tmpPath,
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                ];
            }
        }

        session([
            'profile_tmp_files' => $tmpFiles,
            'profile_notes' => $request->input('notes'),
            'profile_portfolio_url' => $request->input('portfolio_url'),
        ]);

        return view('profile.confirm', [
            'files' => $tmpFiles,
            'notes' => $request->input('notes'),
            'portfolio_url' => $request->input('portfolio_url'),
        ]);
    }

    /**
     * S3に書類アップロード
     */
    public function upload()
    {
        $user = Auth::user();
        $tmpFiles = session('profile_tmp_files', []);
        $notes = session('profile_notes');
        $portfolio_url = session('profile_portfolio_url');

        foreach ($tmpFiles as $type => $fileInfo) {
            $tmpPath = $fileInfo['tmp_path'];
            $originalName = $fileInfo['original_name'];

            if (! Storage::disk('local')->exists($tmpPath)) {
                continue;
            }

            $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $originalName);
            $filename = "{$type}_".time()."_{$safeName}";
            $s3Path = "profile_files/{$user->id}/{$filename}";

            $localFullPath = Storage::disk('local')->path($tmpPath);

            // S3にアップロード
            Storage::disk('s3')->putFileAs(
                "profile_files/{$user->id}",
                $localFullPath,
                $filename
            );

            // ローカルの一時ファイルを削除する
            Storage::disk('local')->delete($tmpPath);

            // DBにレコードを保存
            ProfileFile::updateOrCreate(
                ['user_id' => $user->id, 'type' => $type],
                [
                    'filename' => $filename,
                    'path_s3' => $s3Path,
                    'notes' => $notes,
                    'portfolio_url' => $portfolio_url,
                ]
            );
        }

        // セッションをクリア
        session()->forget(['profile_tmp_files', 'profile_notes', 'profile_portfolio_url']);

        return view('profile.complete', [
            'success' => 'ファイルをS3にアップロードしました！',
        ]);
    }

     /**
     * 履歴書の一時保存処理
     */

    public function save(Request $request)
    {
        DB::transaction(function () use ($request) {
            $user = Auth::user();

            $profileDraft = ProfileDraft::firstOrNew(['user_id' => $user->id]);
            $profileDraft->fill($request->except('careers'));
            $profileDraft->save();

            // careersの再登録
            $careers = $request->input('careers', []);
            $profileDraft->careerdrafts()->delete();
            $filtered = array_filter($careers, fn ($item) =>
                !empty($item['target_date']) && !empty($item['body'])
            );

            $profileDraft->careerdrafts()->createMany($filtered);
        });

        return redirect()->route('profile.edit')->with('success', '履歴書を一時保存しました');
    }

}
