## プロジェクト名

COACHTECH お問い合わせフォーム

## 概要

### プロジェクトの目的

- 一般ユーザーがフォームから問い合わせができる
- 管理者としてログインすると問い合わせ内容の確認・タグの編集ができる

### 実装した機能（問い合わせフォーム）

#### 表示画面一覧

- 入力画面
- 確認画面
- 完了画面

#### 入力項目一覧

- 苗字
- 名前
- 性別
- メールアドレス
- 電話番号
- 住所
- 建物名
- お問い合わせの種類
- タグ
- お問い合わせの内容

### 実装した機能（管理画面）

#### 表示画面一覧

- 管理者登録画面
- 管理者ログイン画面
- 管理画面（問い合わせ一覧、タグ一覧）
- お問い合わせ詳細ページ
- タグ編集ページ

## ER図

</> Markdown
![ER図](images/ER図.png)

## 環境構築手順

### Laravelプロジェクトの作成

- Visual Studio CodeおよびDocker Desktopをインストール
- ターミナル上で以下のDockerコマンドを実行しLaravel10.0を指定しプロジェクトを作成する
  docker run --rm \
   -u "$(id -u):$(id -g)" \
   -v "$(pwd):/var/www/html" \
   -w /var/www/html \
   -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
   laravelsail/php82-composer:latest \
   composer create-project laravel/laravel:^10.0 contact-form-app

### Laravel Sailのインストール

- 生成されたcontact-form-appディレクトリに移動し、以下のコマンドを実行しLaravel Sailをインストールする
  docker run --rm \
   -u "$(id -u):$(id -g)" \
   -v "$(pwd):/var/www/html" \
   -w /var/www/html \
   -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
   laravelsail/php82-composer:latest \
   composer require laravel/sail --dev
- 以下のコマンドを実行し、Sailの設定ファイルをパブリッシュする（MySQLを選択）
  docker run --rm \
   -u "$(id -u):$(id -g)" \
   -v "$(pwd):/var/www/html" \
   -w /var/www/html \
   -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
   laravelsail/php82-composer:latest \
   php artisan sail:install --with=mysql

### .envファイルの設定

- .envファイルを開きデータベース接続情報が以下と一致していることを確認する
  DB_CONNECTION=mysql
  DB_HOST=mysql
  DB_PORT=3306
  DB_DATABASE=laravel
  DB_USERNAME=sail
  DB_PASSWORD=password

### フロントエンドのセットアップ (Vite & Tailwind CSS)

#### このセクションはSail up後に実施

- 以下のコードをターミナルで実行し、NPM依存パッケージのインストール
  sail npm install
- 以下のコードを実行し、Tailwind CSSのインストール
  sail npm install -D tailwindcss@^3.4.0 postcss autoprefixer
  sail npm install alpinejs
- 設定ファイルを生成する
  sail npx tailwindcss init -p
- Tailwind CSSのテンプレートパスの設定
  tailwind.config.jsを開き以下のように設定する
  /** @type {import("tailwindcss").Config} \*/
  export default {
  content: [
  "./resources/**/_.blade.php",
  "./resources/\*\*/_.js",
  "./resources/\*_/_.vue",
  ],
  theme: {
  extend: {},
  },
  plugins: [],
  }
- 既存のresourceディレクトリを削除し、提供リポジトリのresourceディレクトリを以下のコードを実行し、配置する
  git clone https://github.com/coachtech-prepared-file/Preparedblade-ConfirmationTest-ContactForm.git
- ターミナル上で以下のコードを実行しVite開発サーバーを起動したままにする
  sail npm run dev

### phpMyAdminの追加

- compose.yamlを開き、mysqlサービスの後に以下の設定を追加する
  phpmyadmin:
  image: 'phpmyadmin:latest'
  ports: - '${FORWARD_PHPMYADMIN_PORT:-8080}:80'
        environment:
            PMA_HOST: mysql
            PMA_USER: '${DB_USERNAME}'
  PMA_PASSWORD: '${DB_PASSWORD}'
  networks: - sail
  depends_on: - mysql

### Sailの起動とエイリアスの設定

- 以下のコードを実行し、Sailをバックグラウンドで起動
  ./vendor/bin/sail up -d
- エイリアスを設定し'sail'だけでコマンドを実行できるようにする（以下はbashの場合）
  echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.bashrc
- シェルを再起動するか、新しいターミナルを開いてエイリアスを有効にする
  exec $SHELL

### アプリケーションキーの生成

- ルートで以下のコマンドを実行する
  sail artisan key:generate

### データベースのマイグレーションと初期データ投入

- 以下のコマンドでテーブルを作成し、初期データを投入する
  sail artisan migrate --seed

## 使用技術

- Laravel 10
- MySQL
- Nginx
- Docker
- GitHub
- PostMan

## APIエンドポイント一覧

- GET /api/contacts - 問い合わせ一覧取得
- GET /api/contacts/{id} - 問い合わせ詳細取得

## 開発環境URL

- 問い合わせフォームのリンク
  http://localhost
- 管理者ログイン画面
  http://localhost/login

## 作成者

瓜原優生
