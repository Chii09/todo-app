# Todo アプリ

<p>
  <img src="https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/SQLite-003B57?logo=sqlite&logoColor=white" alt="SQLite">
</p>

タスクの追加・一覧・編集・完了の切り替え・削除ができる Todo アプリです。
Web アプリが動く仕組み（ルーティング → コントローラー → データベース → 画面）を自分の手で理解するために、PHP と Laravel で一から開発しています。

## 目次

- [なぜ作ったか](#なぜ作ったか)
- [機能](#機能)
- [使用技術](#使用技術)
- [開発の目的と期間](#開発の目的と期間)
- [設計のポイント](#設計のポイント)
- [苦労した点と解決方法](#苦労した点と解決方法)
- [AI の使い方](#ai-の使い方)
- [テスト](#テスト)
- [ルーティング一覧](#ルーティング一覧)
- [テーブル設計](#テーブル設計)
- [ディレクトリ構成](#ディレクトリ構成)
- [環境構築](#環境構築)
- [トラブルシューティング](#トラブルシューティング)
- [今後の予定](#今後の予定)

## なぜ作ったか

- **サーバー側の仕組みを理解したかった**
  サーバー側の仕組みも理解したいと思い、PHP と Laravel で一から作ることにしました。
- **自分のコードを、自分の言葉で説明できるようになりたかった**
  以前、AI にコードを書かせて動くものを作ったことがありますが、そのコードを自分で説明できませんでした。その反省から、このアプリでは **コードをすべて自分で書く** と決めています。

今は学習のために作っているアプリで、使っているのは自分だけです。今後はログイン機能を付けて公開し、友人に使ってもらいながら改善していく予定です（[今後の予定](#今後の予定)）。

## 機能

| 機能 | 内容 |
| --- | --- |
| 一覧表示 | 登録したタスクを一覧で表示。完了したタスクには ✅ と取り消し線を表示。期限があるタスクには期限も表示し、期限切れ（今日より前で未完了）のものは赤く表示 |
| 追加 | フォームからタスクを追加。期限（任意）もカレンダーで選べる。タイトルが空・255 文字超のときは日本語のエラーメッセージを表示 |
| 編集 | 現在のタイトルと期限が入った状態のフォームで書き換え。期限は消すこともできる |
| 完了 / 未完了の切り替え | ボタン 1 つで状態を切り替え |
| 削除 | 確認ダイアログで「OK」を押したときだけ削除 |

## 使用技術

| 分類 | 技術 |
| --- | --- |
| 言語 | PHP 8.5 |
| フレームワーク | Laravel 13 |
| テンプレート | Blade（Blade コンポーネントによるレイアウト） |
| スタイリング | Tailwind CSS v4 |
| ビルドツール | Vite 8 |
| データベース | SQLite |
| 開発環境 | WSL2（Ubuntu）、VS Code |
| バージョン管理 | Git / GitHub |

## 開発の目的と期間

- **目的:** PHP は基礎を学んだ程度で、Laravel は未経験だったため、CRUD（作成・読み取り・更新・削除）を一通り自分の手で実装し、Web アプリの基本的な仕組みを理解すること
- **期間:** 2026 年 9 月 27 日 〜（MVP は 10 月 14 日に完成。その後も改善を継続中）
- **体制:** 個人開発

## 設計のポイント

### 役割ごとにコードを分ける（MVC）

| 役割 | このアプリでは | やっていること |
| --- | --- | --- |
| ルート | `routes/web.php` | URL と HTTP メソッドから、担当のメソッドに振り分ける |
| コントローラー（C） | `TaskController` | リクエストごとの手順をまとめる |
| モデル（M） | `Task` | データベースとやりとりする |
| ビュー（V） | `resources/views/tasks/*.blade.php` | 画面（HTML）を作る |

役割を分けているので、Tailwind CSS で見た目を整えたときは、ビューだけを直せば済みました。
「期限切れかどうか」の判断はタスクのデータについてのルールなので、モデルに `isOverdue()` というメソッドとして書き、ビューはそれを呼ぶだけにしています。

### URL は「何を」、HTTP メソッドは「どうするか」（RESTful）

同じ `/tasks/{id}` でも、PUT なら更新、DELETE なら削除というように、HTTP メソッドで処理を分けています。HTML のフォームは GET と POST しか送れないため、`@method` で PUT・PATCH・DELETE を指定しています。
完了の切り替えだけは「ボタン 1 つで状態を反対にする」特別な操作なので、分かりやすさを優先して `/tasks/{id}/toggle` という専用の URL にしました。

### セキュリティ

- **入力チェックはサーバー側で行う**
  ブラウザの画面は、ユーザーが開発者ツールなどで書き換えられます。そのため、追加・編集の両方で、サーバー側の `validate()` でタイトルと期限を検証しています。エラーメッセージは `lang/ja/validation.php` で日本語にしました。
- **マスアサインメント対策**
  最初は 1 項目ずつ代入していましたが、`Task::create()` / `update()` でまとめて保存する形に書き換えました。まとめて保存すると、悪意のあるユーザーがフォームに項目を足して送ったときに、意図しないカラムまで書き込まれる危険があります。そこで、モデルに許可リスト（Laravel 13 の `#[Fillable(['title', 'due_date'])]`）を書き、`title` と `due_date` だけを書き込めるようにしています。
- **CSRF 対策**
  すべてのフォームに `@csrf` を書いています。
  学習のために `@csrf` を外して試したところ、予想と違って送信できてしまいました。そこでフレームワークのコード（`PreventRequestForgery`）を読み、Laravel 13 では、ブラウザが付ける `Sec-Fetch-Site` ヘッダーで同じサイトからの送信かどうかもチェックしていると分かりました。ヘッダーを付けない curl で送ると、419 エラーで拒否されることも確かめています。

### 使いやすさ

- **存在しないタスクは 404 に**
  `find()` は見つからないと `null` を返し、次の行でエラーになることを確かめたうえで、`findOrFail()` に変更しました。
- **誤操作の防止**
  削除ボタンに確認ダイアログを付け、キャンセルしたときは送信されないようにしました。
- **レイアウトの共通化**
  HTML の骨組みと CSS の読み込みを Blade コンポーネント（`<x-layout>`）にまとめ、全画面の見た目をそろえています。

## 苦労した点と解決方法

### ページの表示が約 4 秒かかる

開発の途中で、ページを開くたびに約 4 秒かかるようになりました。原因を調べたところ、WSL（Ubuntu）から Windows 側のフォルダにあるファイルを読み込む処理が遅いことがわかりました。
プロジェクトを WSL 側のフォルダ（`~/dev/todo-app`）に移したことで、表示が **約 0.3 秒** に改善しました。

### ルートの `{id}` と Blade の `{{ $task->id }}` の使い分け

URL の中の番号を扱う場面で、ルート定義の `{id}`（値が入る場所の目印）と、Blade で値を表示する `{{ $task->id }}` を混同しました。
「どのファイルに書いているか」「値を取り出すのか、目印なのか」で整理し、ページのソースを表示して、実際に出力される URL を確かめながら修正しました。

## AI の使い方

AI（Claude Code）には、コードを書かせるのではなく、**解説・ヒント・コードレビューの役** を任せています。

- **コードはすべて自分で書く**
  開発を始めた日に、AI が先に書いたコードがありましたが、「自分で書いて理解する」と決めて、すべて捨てて書き直しました。
- **分からないときは、答えではなくヒントをもらう**
  行き詰まったときは、穴埋めの形などでヒントをもらい、最後は自分で書いています。
- **自分の言葉で説明できるか確かめる**
  書いたコードは、AI からの「なぜそうしたのか」という質問に、自分の言葉で答えて確かめています。
- **つまずきを記録して復習する**
  つまずいた点は毎回 [`docs/PROGRESS.md`](docs/PROGRESS.md) の「つまずきメモ」に記録し、次の作業の始めに復習クイズで確認しています。

## テスト

PHPUnit の Feature Test で、ブラウザでの確認を自動にしています。

| テスト | 確かめていること |
| --- | --- |
| `test_title_is_required` | タイトルを空のまま追加しようとすると、`title` のエラーが返り、タスクは保存されない |

わざと `validate()` から `required` を外すと、このテストが失敗することも確かめています。

```bash
php artisan test
```

## ルーティング一覧

| メソッド | URL | コントローラー | 内容 |
| --- | --- | --- | --- |
| GET | `/tasks` | `TaskController@index` | 一覧表示 |
| GET | `/tasks/create` | `TaskController@create` | 追加フォーム |
| POST | `/tasks` | `TaskController@store` | 追加 |
| GET | `/tasks/{id}/edit` | `TaskController@edit` | 編集フォーム |
| PUT | `/tasks/{id}` | `TaskController@update` | 更新 |
| PATCH | `/tasks/{id}/toggle` | `TaskController@toggle` | 完了 / 未完了の切り替え |
| DELETE | `/tasks/{id}` | `TaskController@destroy` | 削除 |

## テーブル設計

**tasks**

| カラム | 型 | 説明 |
| --- | --- | --- |
| id | integer | 主キー |
| title | string | タイトル（必須） |
| description | text | 説明（空でも可。今はフォームから入力できない） |
| due_date | date | 期限（空でも可） |
| is_completed | boolean | 完了しているか（初期値: false） |
| created_at / updated_at | timestamp | 作成日時 / 更新日時 |

## ディレクトリ構成

主に自分で作成・編集したファイルです。

```
.
├── app/
│   ├── Http/Controllers/
│   │   └── TaskController.php        # 一覧・追加・編集・更新・切り替え・削除
│   └── Models/
│       └── Task.php
├── database/
│   └── migrations/
│       └── 2026_09_28_025903_create_tasks_table.php
├── docs/
│   └── PROGRESS.md                   # 進捗と学習の記録
├── lang/
│   └── ja/
│       └── validation.php            # 日本語のエラーメッセージ
├── resources/
│   └── views/
│       ├── components/
│       │   └── layout.blade.php      # 共通レイアウト
│       └── tasks/
│           ├── index.blade.php       # 一覧
│           ├── create.blade.php      # 追加フォーム
│           └── edit.blade.php        # 編集フォーム
├── routes/
│   └── web.php
└── tests/
    └── Feature/
        └── TaskTest.php              # Feature Test
```

## 環境構築

### 必要なもの

- PHP 8.3 以上
- Composer
- Node.js / npm

### 手順

```bash
# 1. リポジトリを取得
git clone <このリポジトリの URL>
cd todo-app

# 2. PHP と JavaScript のパッケージをインストール
composer install
npm install

# 3. 環境設定ファイルを作成し、アプリケーションキーを生成
cp .env.example .env
php artisan key:generate

# 4. データベース（SQLite）を作成してテーブルを作る
touch database/database.sqlite
php artisan migrate
```

エラーメッセージを日本語で表示するには、`.env` の `APP_LOCALE` を `ja` にしてください。

```
APP_LOCALE=ja
```

### 起動

ターミナルを 2 つ開き、それぞれで実行します。

```bash
# サーバー
php artisan serve

# CSS のビルド（Tailwind CSS）
npm run dev
```

ブラウザで http://127.0.0.1:8000/tasks を開きます。

## トラブルシューティング

| 症状 | 対処 |
| --- | --- |
| `Unable to locate file in Vite manifest` | `npm run dev` が起動しているか確認する（または `npm run build` を実行する） |
| 見た目（CSS）が反映されない | `npm run dev` を起動し直し、ブラウザで Ctrl + F5 を押す |
| `database.sqlite does not exist` | `touch database/database.sqlite` を実行してから `php artisan migrate` |
| エラーメッセージが英語のまま | `.env` の `APP_LOCALE` を `ja` にして、`php artisan serve` を起動し直す |
| WSL で表示がとても遅い | プロジェクトを Windows 側（`/mnt/c/...`）ではなく、WSL 側のフォルダに置く |

## 今後の予定

「作って終わり」ではなく、公開して使ってもらい、改善を続けていきます。

1. **ログイン機能と認可:** ユーザーごとに、自分のタスクだけを見られるようにする
2. **テストを増やす:** 追加・編集・削除や、他人のタスクにアクセスできないことを確かめる
3. **公開（デプロイ）:** 友人に使ってもらい、フィードバックを記録して改善する
4. **フロントエンドを React + TypeScript に:** Laravel を API にして、技術の幅を広げる

コードの整理として、名前付きルート（`route()`）や、バリデーションを FormRequest に分けることも予定しています。
作りたいアプリは、使ってもらった反応を見ながら決めていきます。
