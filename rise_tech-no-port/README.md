# 構築手順

## 推奨vscode拡張

- Laravel
- Laravel Blade formatter
- Laravel Pint
- PHP Intelephense

## vendor作成

```
composer install
```

## MariaDBの立ち上げ（WSL＆DockerDesktop利用）

```
docker run --detach --env MARIADB_USER=rise_tech --env MARIADB_PASSWORD=rise_tech --env MARIADB_DATABASE=rise_tech --env MARIADB_ROOT_PASSWORD=root -p 3306:3306 mariadb:latest
```

## ローカル用メールサーバー立ち上げ（WSL＆DockerDesktop利用）

```
docker run -d --restart unless-stopped -p 8025:8025 -p 1025:1025 axllent/mailpit
```

## MongoDBの立ち上げ（WSL＆DockerDesktop利用）

```
docker run -d -p 27017:27017 mongo:latest
```

データの管理はMongoDB Compass推奨
https://www.mongodb.com/ja-jp/products/tools/compass

## デバッグ情報

```
http://rise_tech.test/telescope
```

## seed実行前の準備

郵便番号データを取得して、csvファイルを `database/data` に配置する

```
https://www.post.japanpost.jp/zipcode/dl/kogaki/zip/ken_all.zip
```

## ハローワークのデータ登録

data_idは公式API参照（データ量が多すぎるので都道府県単位での取得が必須）
```
↓東京の場合
php .\artisan app:sync-hello-work-job --data_id=M113
```

## JoBinsのデータ登録

```
php .\artisan app:sync-jobins-job
```
