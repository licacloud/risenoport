<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZipCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = base_path('database/data/KEN_ALL.CSV');

        if (! file_exists($filePath)) {
            throw new \RuntimeException('KEN_ALL.CSV が見つかりません: '.$filePath);
        }

        $uniqueByCode = [];

        $csv = new \SplFileObject($filePath);
        $csv->setFlags(\SplFileObject::READ_CSV | \SplFileObject::SKIP_EMPTY | \SplFileObject::DROP_NEW_LINE);

        $cities = City::pluck('id', 'code')->toArray();

        foreach ($csv as $row) {
            if ($row === null || $row === false) {
                continue;
            }

            // 空行や不正行をスキップ
            if (! is_array($row) || count($row) < 9) {
                continue;
            }

            // SJIS-win -> UTF-8 変換（各フィールド）
            $row = array_map(function ($value) {
                if ($value === null) {
                    return '';
                }

                return mb_convert_encoding((string) $value, 'UTF-8', 'SJIS-win');
            }, $row);

            // 列の想定（KEN_ALL.CSV 標準仕様）
            // 0: 自治体コード(全国地方公共団体コード JIS X 0402 5桁)
            // 2: 郵便番号（7桁）
            // 8: 町域名（日本語）
            $cityCode = trim($row[0] ?? '');
            $code = trim($row[2] ?? '');
            $townJa = trim($row[8] ?? '');

            if ($code === '' || $townJa === '') {
                continue;
            }

            // 重複（同一自治体コードで複数行）を1件に集約
            if (isset($uniqueByCode[$code])) {
                continue;
            }

            if ($townJa === '以下に掲載がない場合') {
                $townJa = null;
            }
            if (! isset($cities[$cityCode])) {
                // 対応できない市区町村コードはスキップ
                continue;
            }
            $uniqueByCode[$code] = [
                'code' => $code,
                'city_id' => $cities[$cityCode],
                'label' => $townJa,
            ];
        }

        $zipCodes = array_values($uniqueByCode);

        if (empty($zipCodes)) {
            return; // 何もなければ終了
        }

        $now = now();
        foreach ($zipCodes as &$zipCode) {
            $zipCode['created_at'] = $now;
            $zipCode['updated_at'] = $now;
        }
        unset($zipCode);

        foreach (array_chunk($zipCodes, 1000) as $chunk) {
            DB::table('zip_codes')->insert($chunk);
        }
    }
}
