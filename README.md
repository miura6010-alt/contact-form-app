# COACHTECH お問い合わせフォーム

## 概要
COACHTECH 確認テストの作成物です。
確認テストを通して、教材で学んだバックエンド技術（Laravel, DB設計, テスト）を実践的にアウトプットし、復習箇所を洗い出すことを目的としました。
本システムは、一般ユーザーが利用する公開のお問い合わせフォームです。
誰でもお問い合わせを送信でき、管理者はログイン後にその内容を確認・管理します。

### 実装した機能

- お問い合わせの入力・確認・登録
- 管理者の登録・ログイン
- お問い合わせの検索・詳細表示・削除
- タグ管理
- REST APIによるお問い合わせの取得・登録・更新・削除

## ER図

![ER図](docs/er-diagram.png)

## 環境構築手順

### 事前準備

Git、Docker、Docker Composeが利用できる環境を用意してください。

### 1. リポジトリのクローン

```bash
git clone https://github.com/miura6010-alt/contact-form-app.git
cd contact-form-app
```

### 2. 環境変数の設定

```bash
cp .env.example .env
```

.envファイルのデータベース接続情報を以下のように変更してください。

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### 3. Composer依存パッケージのインストール

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
    laravelsail/php85-composer:latest \
    composer install
```

### 4. Laravel Sailの起動

```bash
./vendor/bin/sail up -d
```

### 5. アプリケーションキーの生成

```bash
./vendor/bin/sail artisan key:generate
```

### 6. マイグレーション・シーディング

```bash
./vendor/bin/sail artisan migrate --seed
```

### 7. NPM依存パッケージのインストール

```bash
./vendor/bin/sail npm install
```

### 8. Vite開発サーバーの起動

```bash
./vendor/bin/sail npm run dev
```

Vite開発サーバーは起動したままにしてください。

ブラウザで http://localhost にアクセスしてください。

### テスト用アカウント

- メールアドレス：test@example.com
- パスワード：password

### テスト実行方法

別のターミナルを開き、以下のコマンドを実行してください。

```bash
./vendor/bin/sail artisan test
```

### コンテナの停止

```bash
./vendor/bin/sail down
```

## 使用技術

- PHP 8.5.12
- Laravel 10.50.5
- Laravel Fortify 1.34.1
- MySQL 8.4.11
- Docker
- Docker Compose
- Laravel Sail
- Vite
- Tailwind CSS 3.4.19
- Alpine.js
- phpMyAdmin
- PHPUnit
- Laravel Pint

## APIエンドポイント一覧

| HTTPメソッド | URI | 説明 | 認証 |
| --- | --- | --- | --- |
| GET | /api/v1/contacts | お問い合わせ一覧（検索・ページネーション付き） | 不要 |
| GET | /api/v1/contacts/{contact} | お問い合わせ詳細（カテゴリ・タグ含む） | 不要 |
| POST | /api/v1/contacts | お問い合わせ新規作成 | 不要 |
| PUT | /api/v1/contacts/{contact} | お問い合わせ更新 | 不要 |
| DELETE | /api/v1/contacts/{contact} | お問い合わせ削除 | 不要 |

## 開発環境URL

- お問い合わせ画面：http://localhost/
- 管理者登録画面：http://localhost/register
- ログイン画面：http://localhost/login
- 管理画面：http://localhost/admin
- phpMyAdmin：http://localhost:8080

## 作成者
三浦瑠斗
