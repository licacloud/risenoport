<?php

namespace App\Console\Commands;

use App\Models\JobinsCompany;
use App\Models\JobinsJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use MongoDB\Driver\BulkWrite;
use MongoDB\Driver\Manager;

class SyncJobinsJob extends SyncHelloWorkJob
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-jobins-job';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Jobinsから求人情報を同期するコマンド';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 処理開始ログ出力。
        $this->info('Syncing Jobins job');

        try {
            DB::beginTransaction();

            $manager = new Manager(env('MONGODB_URI'));
            foreach ([env('JOBINS_DIRECT_JOB_URL'), env('JOBINS_SHARE_JOB_URL')] as $url) {
                $companyMst = JobinsCompany::pluck('id', 'name')->toArray();
                $companies = [];
                $works = [];
                if (($handle = fopen($url, 'r')) !== false) {
                    $data = [];

                    // 1行目をヘッダとして取得
                    if (($header = fgetcsv($handle)) !== false) {
                        $bulk = new BulkWrite;
                        while (($row = fgetcsv($handle)) !== false) {
                            // ヘッダと行を組み合わせて連想配列に
                            $data = array_combine($header, $row);

                            if (empty($data['求人ID'])) {
                                continue;
                            }

                            // いったんIT関連以外を除外
                            if (empty($data['職種（大分類）']) || ! in_array($data['職種（大分類）'], ['ITエンジニア【システム開発・SE・インフラ】', 'Web・インターネット・ゲーム'])) {
                                continue;
                            }

                            $bulk->update(
                                ['求人ID' => $data['求人ID']],
                                ['$set' => $data],
                                ['upsert' => true]
                            );

                            // 企業データの処理
                            if (empty($companyMst[$data['採用企業']]) && ! in_array($data['採用企業'], array_column($companies, 'name'))) {
                                $companyData = $this->pickCompanyData($data);
                                $companies[] = $companyData;
                            }

                            // 求人データの処理
                            $works[] = $this->pickJobData($data);
                        }

                        // 企業・求人情報をupsert
                        if (! empty($companies)) {
                            JobinsCompany::upsert($companies, uniqueBy: ['name'], update: (new JobinsCompany)->getFillable());
                        }
                        if (! empty($works)) {
                            $company_id_map = JobinsCompany::pluck('id', 'name')->toArray();
                            $works = array_map(function ($job) use ($company_id_map) {
                                $job['jobins_company_id'] = $company_id_map[$job['company_name']];
                                unset($job['company_name']);

                                return $job;
                            }, $works);
                            foreach (array_chunk($works, 100) as $chunk) {
                                JobinsJob::upsert($chunk, uniqueBy: ['kjno'], update: (new JobinsJob)->getFillable());
                            }
                        }
                        $manager->executeBulkWrite(env('MONGODB_DATABASE', 'rise_tech').'.jobins_jobs', $bulk);
                    }

                    fclose($handle);
                } else {
                    echo 'CSVを開けませんでした';
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            var_dump($e->__toString());
            $this->error('Error during synchronization: '.$e->getMessage());
            DB::rollBack();

            return Command::FAILURE;
        }

        // 同期処理が成功した場合
        $this->info('Sync completed successfully.');

        return Command::SUCCESS;
    }

    /**
     * 企業データを抽出するヘルパーメソッド
     */
    private function pickCompanyData(array $data): array
    {
        return [
            'name' => $data['採用企業'] ?? null,
            'listed' => $data['株式公開'] ?? null,
            'sales' => $data['売上高'] ?? null,
            'capital' => $data['資本金'] ?? null,
            'employees' => $data['従業員数'] ?? null,
            'founded' => $data['設立年月'] ?? null,
            'description' => $data['会社概要'] ?? null,
            'headquarters' => $data['本社所在地'] ?? null,
        ];
    }

    /**
     * 求人データを抽出するヘルパーメソッド
     */
    private function pickJobData(array $data): array
    {
        return [
            'kjno' => $data['求人ID'],
            'company_name' => $data['採用企業'] ?? null,
            'jobins_agent' => $data['提供エージェント'] ?? null,
            'title' => $data['求人名'] ?? null,
            'employment_type' => $data['雇用形態'] ?? null,
            'contract_period' => $data['契約期間'] ?? null,
            'required_experience' => $data['応募条件'] ?? null,
            'welcome_experience' => $data['歓迎条件'] ?? null,
            'description' => $data['仕事内容'] ?? null,
            'description_remark' => $data['仕事内容（変更の範囲）'] ?? null,
            'background' => $data['募集背景'] ?? null,
            'prefecture' => $data['勤務地'] ?? null,
            'address' => $data['勤務地詳細'] ?? null,
            'workspace_remark' => $data['勤務地（変更の範囲）'] ?? null,
            'worktime' => $data['就業時間'] ?? null,
            'way_of_working' => $data['働き方'] ?? null,
            'holiday' => $data['休日'] ?? null,
            'overtime_work' => $data['残業時間詳細'] ?? null,
            'trial_period' => $data['試用期間詳細'] ?? null,
            'transfer_range' => $data['転勤の可能性'] ?? null,
            'smoking_measures' => $data['受動喫煙対策'] ?? null,
            'salary_min' => $data['年収下限'] ?? null,
            'salary_max' => $data['年収上限'] ?? null,
            'salary_remarks' => $data['給与詳細'] ?? null,
            'welfare_benefits' => $data['福利厚生詳細'] ?? null,
            'bonus' => $data['賞与等詳細'] ?? null,
            'posted_at' => $data['作成日'] ?? null,
        ];
    }
}
