<?php

namespace App\Console\Commands;

use App\Models\City;
use App\Models\HelloWorkCompany;
use App\Models\HelloWorkJob;
use App\Models\ZipCode;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use MongoDB\Driver\BulkWrite;
use MongoDB\Driver\Manager;

class SyncHelloWorkJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-hello-work-job {--data_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'ハローワークから求人情報を同期するコマンド';

    const URL = 'https://teikyo.hellowork.mhlw.go.jp/teikyo/api/2.0/';

    private array $cityIds = [];

    private array $zipCodeIds = [];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // M101~M147
        $dataId = $this->option('data_id');
        if (! $dataId) {
            $this->error('The --data_id option is required.');

            return Command::FAILURE;
        }

        // 処理開始ログ出力。
        $this->info("Syncing Hello Work job with data_id: {$dataId}");

        // トークン取得
        $response = Http::asForm()->post(self::URL.'auth/getToken', [
            'id' => env('HELLO_WORK_API_ID'),
            'pass' => env('HELLO_WORK_API_PASS'),
        ])->throw()->body();
        $data = $this->xmlToJson($response);
        $token = $data['token'] ?? null;
        if (! $token) {
            $this->error('Failed to obtain token from Hello Work API.');

            return Command::FAILURE;
        }

        try {
            DB::beginTransaction();
            // 求人一覧取得（ページ数取得とdata_idのチェック）
            $response = Http::asForm()->post(self::URL.'kyujin', [
                'token' => $token,
            ])->throw()->body();
            $data = $this->xmlToJson($response);
            $page = 0;
            foreach ($data['kyujin_list']['data'] as $kyujin) {
                if ($kyujin['data_id'] === $dataId) {
                    $this->info("Found job with data_id: {$dataId}");
                    $page = $kyujin['page'];
                    break;
                }
            }
            if ($page === 0) {
                $this->error("Job with data_id: {$dataId} not found.");

                return Command::FAILURE;
            }

            // 指定したdata_idの求人情報を取得
            $manager = new Manager(env('MONGODB_URI'));
            $companyIds = [];
            $this->cityIds = City::pluck('id', 'code')->toArray();
            $this->zipCodeIds = ZipCode::pluck('id', 'code')->toArray();
            for ($i = 1; $i <= $page; $i++) {
                $response = Http::asForm()->post(self::URL."kyujin/$dataId/$i", [
                    'token' => $token,
                ])->throw()->body();
                $data = $this->xmlToJson($response);
                if (empty($data['kyujin'])) {
                    continue;
                }

                $companies = [];
                $works = [];
                $bulk = new BulkWrite;
                foreach ($data['kyujin']['data'] as $kyujin) {
                    // いったんIT関連以外を除外
                    if ($this->skgybruiIsIt($kyujin) === false) {
                        continue;
                    }
                    $bulk->update(
                        ['kjno' => $kyujin['kjno']],
                        ['$set' => $kyujin],
                        ['upsert' => true]
                    );
                    $works[] = $this->pickJobData($kyujin);

                    if (! in_array($kyujin['jgshno'], $companyIds, true)) {
                        $companies[] = $this->pickCompanyData($kyujin);
                        $companyIds[] = $kyujin['jgshno'];
                    }
                }
                // 企業・求人情報をupsert
                if (! empty($companies)) {
                    HelloWorkCompany::upsert($companies, uniqueBy: ['jgshono'], update: (new HelloWorkCompany)->getFillable());
                }
                if (! empty($works)) {
                    $company_id_map = HelloWorkCompany::pluck('id', 'jgshono')->toArray();
                    $works = array_map(function ($job) use ($company_id_map) {
                        $job['hello_work_company_id'] = $company_id_map[$job['jgshono']];
                        unset($job['jgshono']);

                        return $job;
                    }, $works);
                    HelloWorkJob::upsert($works, uniqueBy: ['kjno'], update: (new HelloWorkJob)->getFillable());
                }
                $manager->executeBulkWrite(env('MONGODB_DATABASE', 'rise_tech').'.hello_work_jobs', $bulk);
                sleep(1); // API制限を考慮して1秒待機

                $this->info("Synced page {$i}/{$page} for data_id: {$dataId}");
            }
            DB::commit();
        } catch (\Exception $e) {
            $this->error('Error during synchronization: '.$e->getMessage());
            DB::rollBack();

            return Command::FAILURE;
        } finally {
            // 必ずトークン削除を実行
            if (isset($token)) {
                Http::asForm()->post(self::URL.'auth/delToken', [
                    'token' => $token,
                ])->throw();
            }
        }

        // 同期処理が成功した場合
        $this->info('Sync completed successfully.');

        return Command::SUCCESS;
    }

    /**
     * 職業分類がIT関連かどうかを判定する
     */
    private function skgybruiIsIt(array $kyujin): bool
    {
        foreach (['skgybrui1_c', 'skgybrui2_c', 'skgybrui3_c'] as $field) {
            if (! empty($kyujin[$field]) && (strpos($kyujin[$field], '009-') !== false || strpos($kyujin[$field], '010-') !== false)) {
                return true;
            }
        }

        return false;
    }

    /**
     * XML文字列をJSONに変換するヘルパーメソッド
     */
    private function xmlToJson(string $xmlString): array
    {
        $xml = simplexml_load_string($xmlString);
        $json = json_encode($xml);

        return json_decode($json, true);
    }

    /**
     * 企業データを抽出するヘルパーメソッド
     */
    private function pickCompanyData(array $kyujin): array
    {
        return [
            'jgshono' => $kyujin['jgshno'],
            'hojin_no' => $kyujin['hojinno'] ?? null,
            'city_id' => $this->cityIds[$kyujin['jgshjusho_c']] ?? null,
            'zip_code_id' => $this->zipCodeIds[$this->removeHyphen($kyujin['jgshyubinno'] ?? null)] ?? null,
            'name' => $kyujin['jgshmei'] ?? null,
            'founded' => $kyujin['sogyo'] ?? null,
            'capital' => $kyujin['shihonkingaku'] ?? null,
            'headquarters' => $kyujin['jgshszci'] ?? null,
            'features' => $kyujin['kaishatokucho'] ?? null,
            'business_content' => $kyujin['jigyony'] ?? null,
            'employees' => $kyujin['jgis_kigyozentai_c'] ?? null,
            'representative' => $kyujin['dhsyamei'] ?? null,
            'website_url' => $kyujin['jgshhp'] ?? null,
        ];
    }

    /**
     * 求人データを抽出するヘルパーメソッド
     */
    private function pickJobData(array $kyujin): array
    {
        return [
            'kjno' => $kyujin['kjno'],
            'jgshono' => $kyujin['jgshno'],
            'zip_code_id' => $this->zipCodeIds[$this->removeHyphen($kyujin['shgbsyubinno'] ?? null)] ?? null,
            'title' => $kyujin['sksu'] ?? null,
            'description' => $kyujin['shigoto_ny'] ?? null,
            'employment_type' => $kyujin['koyokeitai_ssinigai'] ?? $kyujin['koyokeitai_n'] ?? null,
            'contract_period' => $kyujin['koyokikan'] ?? null,
            'trial_period' => $kyujin['sykkn'] ?? null,
            'address' => $kyujin['shgbsjusho'] ?? null,
            'station' => $kyujin['shgbs_myre'] ?? null,
            'workspace_remark' => $kyujin['shgbs_shgbs_tkjk'] ?? null,
            'smoking_measures' => $kyujin['shgbs_okni_jdktentisk_n'] ?? null,
            'is_remote' => (! empty($kyujin['ztkkimmu_c']) && $kyujin['ztkkimmu_c'] == '1'),
            'transfer_range' => $kyujin['tenkin_hani'] ?? null,
            'salary_min' => $kyujin['sikg_aplusbkagen'] ?? null,
            'salary_max' => $kyujin['sikg_aplusbjgn'] ?? null,
            'base_salary' => $kyujin['khky'] ?? null,
            'base_salary_remarks' => $kyujin['khky_label'] ?? null,
            'pay_raise' => $kyujin['shkyrt'] ?? null,
            'bonus' => $kyujin['shoyo'] ?? null,
            'allowance1' => $kyujin['tgktat1'] ?? null,
            'allowance2' => $kyujin['tgktat2'] ?? null,
            'allowance3' => $kyujin['tgktat3'] ?? null,
            'allowance4' => $kyujin['tgktat4'] ?? null,
            'allowance_remarks' => $kyujin['snta_tattfukijk'] ?? null,
            'commuting_allowance' => $kyujin['tskntat'] ?? null,
            'fixed_overtime_pay' => $kyujin['ktizangydi'] ?? null,
            'fixed_overtime_pay_remarks' => $kyujin['ktizangydaitkjk'] ?? null,
            'number_of_working_days' => $kyujin['rodo_thkinjn_nichi'] ?? null,
            'worktime1' => $kyujin['shgjn1_open_close'] ?? null,
            'worktime2' => $kyujin['shgjn2_open_close'] ?? null,
            'worktime3' => $kyujin['shgjn3_open_close'] ?? null,
            'worktime_remarks' => $kyujin['shgjn_tkjk'] ?? null,
            'overtime_work' => $kyujin['jkgi_thkinjn_ji_n'] ?? null,
            'annual_leave' => $kyujin['nenkankjsu_n'] ?? null,
            'holiday' => $kyujin['kyjs'] ?? null,
            'leave' => $kyujin['kyjstosnta'] ?? null,
            'insurance_coverage' => $kyujin['knyhkn'] ?? null,
            'required_experience' => $kyujin['hynakiknt'] ?? null,
            'required_pc_skill' => $kyujin['hynapcskill'] ?? null,
            'posted_at' => $kyujin['uktkymd_seireki'] ?? null,
            'is_published' => isset($kyujin['kokaikibo']) && $kyujin['kokaikibo'] === '1',
        ];
    }

    /**
     * ハイフンを除去するヘルパーメソッド
     */
    private function removeHyphen(?string $str): ?string
    {
        if ($str === null) {
            return null;
        }

        return str_replace('-', '', $str);
    }
}
