<?php

namespace App\Enums;

enum Prefecture: string
{
    case HOKKAIDO = 'hokkaido';
    case AOMORI = 'aomori';
    case IWATE = 'iwate';
    case MIYAGI = 'miyagi';
    case AKITA = 'akita';
    case YAMAGATA = 'yamagata';
    case FUKUSHIMA = 'fukushima';
    case IBARAKI = 'ibaraki';
    case TOCHIGI = 'tochigi';
    case GUNMA = 'gunma';
    case SAITAMA = 'saitama';
    case CHIBA = 'chiba';
    case TOKYO = 'tokyo';
    case KANAGAWA = 'kanagawa';
    case NIIGATA = 'niigata';
    case TOYAMA = 'toyama';
    case ISHIKAWA = 'ishikawa';
    case FUKUI = 'fukui';
    case YAMANASHI = 'yamanashi';
    case NAGANO = 'nagano';
    case GIFU = 'gifu';
    case SHIZUOKA = 'shizuoka';
    case AICHI = 'aichi';
    case MIE = 'mie';
    case SHIGA = 'shiga';
    case KYOTO = 'kyoto';
    case OSAKA = 'osaka';
    case HYOGO = 'hyogo';
    case NARA = 'nara';
    case WAKAYAMA = 'wakayama';
    case TOTTORI = 'tottori';
    case SHIMANE = 'shimane';
    case OKAYAMA = 'okayama';
    case HIROSHIMA = 'hiroshima';
    case YAMAGUCHI = 'yamaguchi';
    case TOKUSHIMA = 'tokushima';
    case KAGAWA = 'kagawa';
    case EHIME = 'ehime';
    case KOCHI = 'kochi';
    case FUKUOKA = 'fukuoka';
    case SAGA = 'saga';
    case NAGASAKI = 'nagasaki';
    case KUMAMOTO = 'kumamoto';
    case OITA = 'oita';
    case MIYAZAKI = 'miyazaki';
    case KAGOSHIMA = 'kagoshima';
    case OKINAWA = 'okinawa';

    /**
     * 日本語名のマッピング
     */
    private static function labels(): array
    {
        return [
            'hokkaido' => '北海道',
            'aomori' => '青森県',
            'iwate' => '岩手県',
            'miyagi' => '宮城県',
            'akita' => '秋田県',
            'yamagata' => '山形県',
            'fukushima' => '福島県',
            'ibaraki' => '茨城県',
            'tochigi' => '栃木県',
            'gunma' => '群馬県',
            'saitama' => '埼玉県',
            'chiba' => '千葉県',
            'tokyo' => '東京都',
            'kanagawa' => '神奈川県',
            'niigata' => '新潟県',
            'toyama' => '富山県',
            'ishikawa' => '石川県',
            'fukui' => '福井県',
            'yamanashi' => '山梨県',
            'nagano' => '長野県',
            'gifu' => '岐阜県',
            'shizuoka' => '静岡県',
            'aichi' => '愛知県',
            'mie' => '三重県',
            'shiga' => '滋賀県',
            'kyoto' => '京都府',
            'osaka' => '大阪府',
            'hyogo' => '兵庫県',
            'nara' => '奈良県',
            'wakayama' => '和歌山県',
            'tottori' => '鳥取県',
            'shimane' => '島根県',
            'okayama' => '岡山県',
            'hiroshima' => '広島県',
            'yamaguchi' => '山口県',
            'tokushima' => '徳島県',
            'kagawa' => '香川県',
            'ehime' => '愛媛県',
            'kochi' => '高知県',
            'fukuoka' => '福岡県',
            'saga' => '佐賀県',
            'nagasaki' => '長崎県',
            'kumamoto' => '熊本県',
            'oita' => '大分県',
            'miyazaki' => '宮崎県',
            'kagoshima' => '鹿児島県',
            'okinawa' => '沖縄県',
        ];
    }

    /**
     * 日本語名を取得
     */
    public function label(): string
    {
        return self::labels()[$this->value] ?? $this->value;
    }

    /**
     * 都道府県の一覧を取得（ローマ字）
     */
    public static function all(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }

    /**
     * 都道府県の選択肢を取得（フォーム用）
     */
    public static function options(): array
    {
        return array_combine(
            array_map(fn ($case) => $case->value, self::cases()),
            array_map(fn ($case) => $case->label(), self::cases())
        );
    }

    /**
     * 都道府県名からenumを取得
     */
    public static function fromName(string $name): ?self
    {
        return self::tryFrom($name);
    }

    /**
     * 都道府県名からenumを取得（値で検索）
     */
    public static function fromValue(string $value): ?self
    {
        return self::tryFrom($value);
    }

    /**
     * 日本語名からenumを取得
     */
    public static function fromLabel(string $label): ?self
    {
        $labels = self::labels();
        $key = array_search($label, $labels);

        return $key ? self::tryFrom($key) : null;
    }
}
