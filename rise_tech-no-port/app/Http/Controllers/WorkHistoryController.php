<?php

namespace App\Http\Controllers;

use App\Models\WorkHistory;
use App\Models\WorkHistoryDraft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class WorkHistoryController extends Controller
{
    /**
     * 職務経歴書編集画面
     */
    public function edit()
    {
        $user = Auth::user();
        $workHistory = WorkHistory::firstOrNew(['user_id' => $user->id]);
        $companies = $workHistory->workCompanyHistories()->with('workProjectHistories')->get();

        return view('work_history.edit', compact('workHistory', 'companies'));
    }

    /**
     * 職務経歴書更新処理
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $workHistory = WorkHistory::firstOrNew(['user_id' => $user->id]);
        $workHistory->fill($request->only(['summary', 'skills', 'license', 'appeal']));
        $workHistory->save();

        // 会社・プロジェクトの更新
        $companies = $request->input('companies', []);
        $workHistory->workCompanyHistories()->delete();
        foreach ($companies as $company) {
            $companyHistory = collect($company)->except('projects')->toArray();
            if (empty($companyHistory['company_name']) && empty($companyHistory['start_date']) && empty($companyHistory['end_date']) &&
                    empty($companyHistory['employment_type']) && empty($companyHistory['business_content']) && empty($companyHistory['capital']) &&
                    empty($companyHistory['employees'])) {
                continue;
            }
            $companyModel = $workHistory->workCompanyHistories()->create($companyHistory);
            $projects = array_filter($company['projects'] ?? [], fn ($item) => ! empty($item['start_date']) && ! empty($item['body']));
            $companyModel->workProjectHistories()->createMany($projects);
        }

        return redirect()->route('work_history.edit')->with('success', '職務経歴書を更新しました');
    }

    /**
     * 職務経歴書ダウンロード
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

        return response($mpdf->Output('職務経歴書.pdf', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="職務経歴書.pdf"',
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
            'Content-Disposition' => 'inline; filename="work_history_preview.pdf"',
        ]);
    }

    /**
     * 職務経歴書プレビューHTML生成
     */
    public function rawPreview()
    {
        $user = Auth::user();
        $workHistory = WorkHistory::firstOrNew(['user_id' => $user->id]);
        $companies = $workHistory->workCompanyHistories()->with('workProjectHistories')->get();

        return view('work_history.raw_preview', compact('workHistory', 'companies'));
    }

    /**
     * 職務経歴書の一時保存処理
     */
    public function save(Request $request)
    {
        $user = Auth::user();
        $workHistoryDraft = WorkHistoryDraft::firstOrNew(['user_id' => $user->id]);
        $workHistoryDraft->fill($request->only(['summary', 'skills', 'license', 'appeal']));
        $workHistoryDraft->save();

        // 会社・プロジェクトの更新
        $companies = $request->input('companies', []);
        foreach ($workHistoryDraft->workCompanyHistoryDrafts as $company) {
            $company->workProjectHistoryDrafts()->delete(); 
        }
        $workHistoryDraft->workCompanyHistoryDrafts()->delete();
        foreach ($companies as $company) {
            $companyHistoryDraft = collect($company)->except('projects')->toArray();
            if (empty($companyHistoryDraft['company_name']) && empty($companyHistoryDraft['start_date']) && empty($companyHistoryDraft['end_date']) &&
                    empty($companyHistoryDraft['employment_type']) && empty($companyHistoryDraft['business_content']) && empty($companyHistoryDraft['capital']) &&
                    empty($companyHistoryDraft['employees'])) {
                continue;
            }
            $companyModel = $workHistoryDraft->workCompanyHistoryDrafts()->create($companyHistoryDraft);
            $projects = array_filter($company['projects'] ?? [], fn ($item) => ! empty($item['start_date']) && ! empty($item['body']));
            $companyModel->workProjectHistoryDrafts()->createMany($projects);
        }

        return redirect()->route('work_history.edit')->with('success', '職務経歴書を一時保存しました');
    }
}
