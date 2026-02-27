<?php

namespace Database\Seeders;

use App\Enums\Prefecture;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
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
            // 6: 都道府県名（日本語）
            // 7: 市区町村名（日本語）
            $code = trim($row[0] ?? '');
            $prefectureJa = trim($row[6] ?? '');
            $cityJa = trim($row[7] ?? '');

            if ($code === '' || $prefectureJa === '' || $cityJa === '') {
                continue;
            }

            // 重複（同一自治体コードで複数行）を1件に集約
            if (isset($uniqueByCode[$code])) {
                continue;
            }

            $prefEnum = Prefecture::fromLabel($prefectureJa);
            if ($prefEnum === null) {
                // 対応できない都道府県名はスキップ
                continue;
            }

            $uniqueByCode[$code] = [
                'prefecture' => $prefEnum->value, // enum値（ローマ字）
                'code' => $code,
                'label' => $cityJa,
            ];
        }

        $cities = array_values($uniqueByCode);

        if (empty($cities)) {
            return; // 何もなければ終了
        }

        $now = now();
        foreach ($cities as &$city) {
            $city['created_at'] = $now;
            $city['updated_at'] = $now;
        }
        unset($city);

        DB::table('cities')->insert($cities);
    }
}
