# 開発進捗

> **ゴール（MVP）:** ブラウザでタスクの追加・一覧・編集・完了・削除ができる Todo アプリ
> **進め方:** コードは自分で書く。Claude は解説・ヒント・レビュー担当
> **使い方:** 作業開始時に `/start`、終了時に `/end`

## 📍 現在地
- **進捗:** MVP 100% ✅ ／ 理解を深める Week 1 完了 ✅
- **今いるステップ:** 期限（`due_date`）をフォームから入力できるようにしている（追加・一覧は完了、編集は確認待ち）
- **次の一歩:** 編集フォームの期限をブラウザで確かめてコミット → README の「今はフォームから入力できない」を直す → テストの続き
- **決めること:** テスト用 DB がプロジェクト直下に `testing` というファイルで作られた → `.gitignore` に足すか、`phpunit.xml` を `:memory:`（メモリの中だけの DB）にするか
- **やりかけ:** 編集フォームの期限（`edit.blade.php` と `update` の `validate` は書いた。未コミット）。宿題: `#[Fillable]` を今回触らなくていい理由
- **任意:** updated_at の実験（何も変えずに `save()` すると updated_at はどうなるか）※任意

## 🗺️ ロードマップ
| # | ステップ | 状態 | 重さ | 主に学ぶこと |
|---|---|---|---|---|
| 0 | 環境構築（PHP、Laravel Boost、SQLite） | ✅ | ― | WSL、artisan |
| 1 | テーブル作成 | ✅ | 小 | DB の基本、マイグレーション |
| 2 | モデルでデータ操作 | ✅ | 小 | PHP の基本、Eloquent、tinker |
| 3 | 一覧表示 | ✅ | **大** | ルーティング、コントローラー、Blade |
| 4 | 追加 | ✅ | 中 | フォーム、POST、CSRF |
| 5 | 入力チェック | ✅ | 小 | バリデーション |
| 6 | 編集 | ✅ | 中 | ルートパラメータ、PUT/PATCH |
| 7 | 完了 / 未完了の切り替え | ✅ | 小 | 更新の応用 |
| 8 | 削除 | ✅ | 小 | DELETE |
| 9 | 見た目を整える | ✅ | 小〜中 | Tailwind CSS |

**％の目安:** 0〜2 で 20% / 3 で 45% / 4〜5 で 60% / 6 で 75% / 7〜8 で 90% / 9 で 100%

## 🌱 次のロードマップ（2026-12〜）
> **方針:** 「作って終わり」ではなく、公開して使ってもらい、改善し続ける。AI には任せず、率いる（提案を採用・却下した理由を記録する）。機能をむやみに増やさない。

| # | 段階 | 状態 | 目的 |
|---|---|---|---|
| 1 | README を整える（何を、誰のために、なぜ。設計のポイント、AI の使い方、今後の予定） | ✅ | 考えを伝えられる状態にする |
| 2 | ログイン機能と認可（自分のタスクだけ見られる） | ⬜ | 認証と認可を理解する |
| 3 | Feature Test | 🔶 | 品質を保証し、テストを理解する |
| 4 | 公開（デプロイ）して友人に使ってもらう | ⬜ | 「育てる」経験を始める |
| 5 | フィードバックを記録して改善 | ⬜ | 改善を繰り返す |
| 6 | Laravel を API 化し、フロントを React + TypeScript に | ⬜ | 技術の幅を広げる |

- 記録用に `docs/decisions.md`（設計判断）と `docs/troubleshooting.md`（つまずき）を作る予定

## 🎯 理解を深めるロードマップ
> **方針:** 機能を増やすより「作ったものを自分の言葉で説明できる」を優先。PHP の基礎は長い講座ではなく、自分のコードを教科書にして学び直す。1 日 30〜60 分、1 つだけ。

### Week 1（10/24〜10/30）: 作ったものを説明できるようにする
- [x] `store` を 1 行ずつ説明（10/24）
- [x] `update` を説明し、`store` との違いを言える（10/24）
- [x] `index` / `create` / `edit` / `toggle` / `destroy` を説明（10/25）
- [x] ルート → コントローラー → モデル → ビューの流れを、自分のアプリで説明（10/31）
- [x] 技術を選んだ理由を 1 文ずつ（PHP / Laravel、SQLite、Tailwind、WSL）（11/2）
- 知識チェック
  - [x] MVC とは何か、それぞれの役割（10/31）
  - [x] RESTful とは何か、HTTP メソッドの使い分け（10/31）
  - [x] CSRF トークンとは何か、なぜ必要か（10/31）
  - [x] バリデーションをサーバー側でもやる理由（10/24）

### Week 2（10/31〜11/6）: 「なぜ」を説明できる改善
- [x] `Task` モデルに `$fillable`（Laravel 13 では `#[Fillable(['title'])]`）、`store` を `Task::create($validated)` にリファクタリング（11/8）
  - [x] `update` も `$task->update($validated)` に（11/8）
- [ ] バリデーションを FormRequest に分離
- [ ] `Route::resource` と名前付きルート（`route()`）
- 知識チェック: `$fillable` と `$guarded`、Eloquent ORM と SQL の違い、マイグレーションの意味

### Week 3（11/7〜11/13）: 仕上げと説明の練習
- [ ] `description` と `due_date` をフォームに追加（小さめに）→ `due_date` は追加・一覧まで完了（12/22）
- [ ] PHPUnit のテストを 1〜2 個
- [ ] 工夫した点を、深く聞かれても説明できるように練習
- [ ] つまずきメモを読み返す
- 認証（ログイン）は余裕があれば。自動生成のコードが増えて説明しにくいので優先度は低め

## 💬 自分の言葉で説明できること
- **マスアサインメント対策:** 1 つずつ代入していた `store` を、`Task::create($validated)` でまとめて保存する形に書き換えた。まとめての代入は、悪い人がフォームに項目（`is_completed` や `is_admin` など）を足すと意図しないカラムまで書き込まれる危険がある。そこでモデルに許可リスト（`$fillable`。Laravel 13 では `#[Fillable]`）を書き、`title` だけを許可した。許可リストを外すと `MassAssignmentException` になることも確認した
- **create と update:** `store` はまだないタスクを作るので `Task::create()`、`update` は `findOrFail` で取り出したタスクを書き換えるので `$task->update()`。どちらも保存までやるので `save()` はいらない。許可リストはどちらにも効く
- **許可リストをモデルに書く理由:** どのカラムに書き込んでよいかはテーブルのデータについてのルールなので、データの担当であるモデルに書く。どこから `create` しても同じルールで守られる
- **PHP / Laravel を選んだ理由:** サーバー側の仕組みも理解したいと思い、PHP と Laravel で一から作り始めた
- **SQLite・Tailwind・WSL を選んだ理由（正直に）:** 初学者なので、技術を比べて選ぶより、まず Laravel の標準の構成で一通り作り切ることを優先した。使ってみて分かった良さ:
  - SQLite: ファイル 1 つで動き、別でサーバーを起動しなくてよいので、すぐ始められた。本番で多くの人が使うなら MySQL などを検討する（`.env` で切り替えられる）
  - Tailwind: CSS ファイルを別に書かず、HTML の `class` だけで見た目を整えられた
  - WSL: 本番のサーバーで多い Linux の環境で、Windows のまま開発できる。ファイルを Windows 側に置いて約 4 秒かかったのを、WSL 側に移して約 0.3 秒にした
- **MVC:** M（モデル）はデータベースとやりとりする係、V（ビュー）は画面を作る係、C（コントローラー）はリクエストごとの手順をまとめる係。役割で分けると、何のコードか分かりやすく、変更もしやすい。Tailwind で見た目を整えたときは、ビューだけを直せば済んだ
- **RESTful:** URL で「何を」（`/tasks/5` ＝ 5 番のタスク）、HTTP メソッドで「どうするか」（GET 見る / POST 作る / PUT・PATCH 変える / DELETE 消す）を表す設計。同じ `/tasks/{id}` を PUT なら更新、DELETE なら削除に使い分けている。URL とメソッドを見るだけで処理が分かり、開発・保守しやすい。`toggle` は特別な操作なので、分かりやすさを優先して専用の URL にした
- **CSRF:** 別のサイトに仕込まれたフォームなどから、ログイン中のユーザーのセッション情報を使って、本人が意図しないリクエストを勝手に送らせる攻撃。フォームに `@csrf` を書くと、見えない入力欄（`<input type="hidden" name="_token">`）にトークンが埋め込まれ、一致しないリクエストは 419 で拒否される
- **調べて確かめた経験（CSRF）:** `@csrf` を外しても追加できたので、フレームワークのコード（`PreventRequestForgery`）を読んだ → Laravel 13 からは、ブラウザが付ける `Sec-Fetch-Site` ヘッダーが `same-origin` ならトークンなしでも通すと分かった。curl（ヘッダーなし）で送ると 419 になることを確認。古いブラウザなどのため `@csrf` は残している
- **リクエストの流れ:** `/tasks` を開くと、ルート（`web.php`）が `TaskController@index` に振り分け → `Task::all()`（M）でタスクを取り出し → `index.blade.php`（V）で一覧の画面にする
- **コントローラー:** リクエストごとの処理の手順をまとめる係。最初はルートに直接書いて動かしていたが、機能が増えると読みにくくなるので分けた（なくても動くが、整理のために必要）
- **store の流れ:** ① 入力をチェック ② 新しいタスクを作り、入力されたタイトルを入れる ③ 保存 ④ 一覧へ redirect
- **update と store の違い:** update は既存のタスクを書き換えるので、まず `findOrFail($id)` で DB から取り出す
- **コントローラーの 7 メソッドは 2 種類:** 画面を見せる係（`index` / `create` / `edit`、最後は `view`）と、DB を変える係（`store` / `update` / `toggle` / `destroy`、最後は `redirect`）
- **create と store / edit と update:** `create`・`edit` はフォームを見せるだけ。実際に作る・書き換えるのは `store`・`update`。`edit` は既存のタスクをフォームに入れるので `findOrFail`、`create` はまだないタスク用なので空のフォーム
- **toggle と destroy に $request と validate がない理由:** ボタンを押すだけでユーザーの入力がないから。受け取るのは URL の id だけで、存在しない id は `findOrFail` が 404 にする
- **サーバー側でバリデーションする理由:** ブラウザの画面はユーザーが開発者ツールなどで書き換えられるため。サーバーは書き換えられない。バリデーションを入れる前に空で送って DB のエラー（NOT NULL）になったことも確認した

## 🧠 つまずきメモ（復習用）
- 「カラム名」と「型」を混同しやすい。例: カラム名 `is_completed`、型は boolean
- カラム名などの文字列は `' '` で囲む。囲まないと `Undefined constant` エラー
- `nullable()`（空を許す）と `default()`（初期値）は別の指示
- 文が入れ子になると `;` も複数必要（`return ...;` と `});`）
- URL（`'/tasks'`）とビュー名（`'tasks.index'`）は別もの。ビュー名に `/` は付けない
- コントローラー内では `App\Models\Task` が namespace のせいで見つからない → `use App\Models\Task;` を書く
- ルートの `[TaskController::class, 'index']` の 'index' はメソッド名と一致させる
- `Route::get('/tasks/create', ...)` の URL に `GET ` を書かない（GET は `Route::get` で指定済み）→ 書くと 404。404 が出たら `php artisan route:list`
- `view()` の2つ目は、渡すデータがあるときだけ書く
- HTML の属性は、その設定を付けたい要素の開始タグに書く（`method` / `action` は `<form>` に）。`<form>` を `<for>` と打ち間違えてもエラーにならない
- 変数は `new` で作ってから使う（`$task = new Task;` を忘れると Undefined variable）
- `Parse error: unexpected ...` は、エラーの出た行の**1つ前の行**の `;` 忘れを疑う
- `validate()` のキーは入力欄の `name`（`'title'`）
- `max` のメッセージはチェック対象ごとに分かれている。文字列（title）に使われるのは `'string'`（`'array'` と書くと英語のまま）
- `'attributes'` は対応表なので `'title' => 'タイトル'` のようにキー（入力欄の name）と値の両方を書く
- bash（WSL）でコマンドを改行するのは `\`（日本語キーボードでは「ろ」か「¥」キー）。`` ` `` は PowerShell 用
- `return` を書かないとブラウザには何も返らない。値を読むだけ（`$task->title;`）では何も起きない
- `find()` は見つからないと `null` を返す → 次の行で `Attempt to read property "title" on null`。`findOrFail()` なら 404
- 原因の行とエラーが出る行は別のことがある（`find()` の null は次の行の `$task->title` でエラー）
- Blade で値を入れるのは `{{ }}`（2 つ重ね）。`{ }` 1 つだとただの文字。ルートの `{id}` は穴あき部分の目印で、ビューでは `$task->id`
- `@foreach ($tasks as $task)` の中で使うのは 1 件の `$task`。`$tasks`（束）には id がない
- ビュー名 `tasks.edit` は `resources/views/tasks/edit.blade.php` のこと。`task.edit`（s なし）だと見つからない
- `@if` で囲むのは「条件によって出したいものだけ」。タイトルやリンクまで囲むと、未完了のタスクが消える
- `@if` の中では 1 は true、0 は false
- `$task->is_completed = !$task->is_completed;` のように、入れる先と入れる値に同じカラム。フォーム入力を使わないときは `$request` も `' '` もいらない
- `<form>` に `method="POST"` がないと GET で送られ、`@method('PATCH')` も効かない
- `<a>` は GET しか送れない。PATCH / PUT / DELETE はフォーム + `@method`
- `<form>` に `method` を書かないと GET（デフォルト）で送られる
- ビュー（blade.php）が必要なのは画面を見せるときだけ。`redirect` で終わる `store` / `update` / `toggle` / `destroy` には不要
- `confirm('...')` だけでは聞くだけ。`return confirm('...')` で送信を止められる
- Tailwind のクラスは必ず `class="..."` の中に書く（`<ul flex>` だと別々の属性と思われて無視される）
- `hover:bg-〇〇` は乗せたときだけ。ふだんの色（`bg-〇〇-500`）も別に必要
- `flex` は「並べたいもの」ではなく、それを包む **親** に付ける。横は `flex`、縦は `flex flex-col`
- `flex` を付けた要素は 1 行をまるごと使う。並べたいものに付けると縦に積み重なる
- `<a>` は文字と同じ扱いで、上下の余白で周りを押しのけない → `inline-block`
- `hover:` はふだんと違う見た目を指定しないと変化しない
- `@class(['クラス' => 条件])`：キーがクラス（`' '` あり）、値が条件（`' '` なし）
- `href` / `action` の中の `{{ }}` は URL の部品。見た目を付けるのは画面に出る文字だけ
- `make:component` で作ったファイルの最初の中身（`<div>` とコメントの名言）は消してから書く。`<!-- -->` の中はコメントで働かない
- `$request->input('title')` は入力を「させる」のではなく、送られてきた入力を「受け取る」
- `redirect('/tasks')` は「`/tasks` を開き直して」とブラウザに伝える。`view()` はその場で画面を作って返す
- `validate` は引っかかるとその行で止まり、元の画面に戻る（下の `save()` まで進まない）
- `create` は「作る」ではなく、作るためのフォームを見せるだけ（作って保存するのは `store`）
- `$task = Task::findOrFail($id);` の `$task` には id ではなく、タスクまるごと（タイトルなど全部）が入る
- `view` は「移動」ではなく、その場で画面を作って返す。移動（開き直す）は `redirect`
- `delete()` は呼んだ時点で DB から消えるので `save()` はいらない
- `/tasks/{id}` の URL が表すのは「どのタスクか」だけ。「変更」「削除」はメソッドが表す。`GET /deleteTask?id=5` のように URL に動詞を入れない（GET で消せるとリンクを踏んだだけで消える）
- CSRF は「ログインしようとする」攻撃ではない。ログイン中の本人のブラウザ（セッション情報）を使って、意図しない操作を送らせる攻撃
- `Vite manifest not found` は `npm run dev` が起動していないとき。タブは Claude Code / `php artisan serve` / `npm run dev` の 3 つ
- ページのソースで探すときは Ctrl + F（例: `_token`）。長い `<script>` は Laravel Boost が開発中だけ入れているもの
- `use` の住所は 1 か所違っても見つからない（`Eloquent\Fillable` ではなく `Eloquent\Attributes\Fillable`）。コピー元と 1 文字ずつ見比べる
- `User.php` をまねるとき、カラム名（`name` など）までコピーしない。`tasks` テーブルのカラムに直す
- `->` の前後にスペースを入れない（`$task->update`）
- テストで送る値は「ユーザーが入力する文字」。`'required|max:255'` は `validate` のルールなので、テストの値に書かない
- `assertSessionHasErrors('title')` は入力欄の名前、`assertDatabaseCount('tasks', 0)` はテーブル名。テーブル名はマイグレーションの `Schema::create('tasks', ...)` で確認できる（モデルは単数形 `Task`、テーブルは複数形 `tasks`）
- 配列 `[ ]` は `' '` で囲まない。囲むとただの文字になる
- `/** */` のコメントはすぐ下のものの説明。`use RefreshDatabase;` はコメントの上に置く
- 処理の順番は ルート → コントローラー → モデル → ビュー。`Task::all()` はコントローラーの **中** に書いてあるので、コントローラーが先
- 空のタイトルを止めるのは `validate`（入力チェック）。`#[Fillable]`（許可リスト）は、まとめて保存してよいカラムを決めるもので、役割が違う
- やっていないことを書かない・言わない（このアプリにブラウザ側の入力チェックはない）
- `$request->validate()` はチェックするだけでなく、合格した入力を連想配列で返す → `$validated = ...` で受け取って `create` に渡す
- 流れはルート（受付）が先、コントローラー（店長）が後。コントローラーの中で `Task` が出てきたら、そこは M に DB の仕事を頼んでいる
- `validate` はエラーを見つける役、`@error` は画面に出す役。フォームごとに `@error` が必要
- id=1 のタスクの due_date が `2026-9-30`（0 なし）で保存されている → フォーム作成時に正しい形式で保存する仕組みを入れる
- `@csrf` を外しても送れた理由: ブラウザが自動で付ける `Sec-Fetch-Site` ヘッダー（手紙の封筒の「どこから出したか」欄）で、同じサイトからの送信だと確認されたから。ヘッダーを付けない curl だと 419。古いブラウザのため `@csrf` は残す
- マスアサインメントの危険: フォームにない項目（`is_completed` など）を足して送られると、意図しないカラムまで書き換えられる。カラム＝テーブルの「列」
- `toggle` だけ専用の URL にした理由: ボタン 1 つで状態を反対にする特別な操作で、入力もない。`update`（タイトル編集）と分けたほうが分かりやすい
- サーバー側でチェックする理由: 画面側のチェックはブラウザの中で動くので外せる（curl なら画面を通らない）。サーバーのコードはユーザーには触れない
- 入力がテーブルに届くまでの門は 2 つ: 門 1 `validate()` はルールに書いた項目だけを返す、門 2 `#[Fillable]` は許可リストの項目だけを保存する。新しい項目は両方に足す
- `validate()` の `'title' => 'required|max:255'` は、左が項目（入力欄の名前）、右がルール。期限は必須ではないので `nullable|date`
- 新しい入力欄は、上の欄の `@error` 〜 `@enderror` の下に置く（間に入れると、エラーがどの欄のものか分かりにくい）
- カラム名は正確に（`$task->date` ではなく `$task->due_date`）。フォームの `name` と同じ
- `class` をコピーしたら 1 つずつ見比べる（`px-1` と `py-1` を間違えた）。HTML は改行しても見た目は変わらないので、長い行は分けてよい

## 🔧 環境メモ
- プロジェクトは WSL 側の `~/dev/todo-app`（2026-10-01 に Windows 側から引っ越し。表示が約 4 秒 → 0.3 秒に）
- 開き方: PowerShell で `wsl` → `cd ~/dev/todo-app` → `code .`（VS Code を WSL モードで開く）/ `claude`
- 旧フォルダ `C:\Users\merot\dev\laravel-app\task-manager` はバックアップとして残してある（使わない）
- `~/dev/task-manager` は 9 月に Sail で作った別のプロジェクト（触らない）
- GitHub: https://github.com/Chii09/todo-app（`main` ブランチ）。コミットしたら `git push` で反映
- 作業中のタブ: Claude Code / `php artisan serve` / `npm run dev`（Tailwind の CSS を作る係）
- PHP は `~/.config/herd-lite/bin`（php.new で導入）。DB は SQLite（`database/database.sqlite`）
- スマホでは OneDrive アプリの `task-manager/PROGRESS.md` で見られる（Claude の応答が終わるたびに自動で同期される）
- 言語は `.env` の `APP_LOCALE=ja`。日本語メッセージは `lang/ja/validation.php`（ないものは `lang/en` が使われる）
- VS Code の WSL モードでは、PHP などの拡張機能を「WSL: Ubuntu にインストール」する必要がある
- サーバーは別タブで起動（`wsl` → `cd ~/dev/todo-app` → `php artisan serve`）
- タイムゾーンは `Asia/Tokyo`（id=1 のタスクは変更前に UTC で保存されたもの）

---

# 📓 作業日誌

## 2026-12-22
### やったこと
- PROGRESS.md を「学習の記録」として書き直した（見出しと言い回しを整理）
- 期限（`due_date`）をフォームから入力できるようにした
  - A-1: 追加フォームに `<input type="date" name="due_date">`。`npm run dev` を忘れて `Vite manifest not found` → 起動して解決
  - A-2: `store` の `validate()` に `'due_date' => 'nullable|date'`、`#[Fillable(['title', 'due_date'])]`。期限を入れたタスクは `2026-12-25`、入れないタスクは null で保存されることを確認
  - A-3: 一覧に `@if ($task->due_date)` で期限があるときだけ表示。迷ったこと: カラム名を `date` と書いた、`<span>` の中身が空 → 穴埋めで解決
  - ここまでをコミット
  - A-4: 編集フォームに `value="{{ $task->due_date }}"` 付きの日付の欄、`update` の `validate()` にも同じルール（ブラウザでの確認はまだ）

### 次にやること
- 編集フォームをブラウザで確かめる（今の期限が入っているか、変更・削除できるか、id=1 の `2026-9-30` を選び直して正しい形にする）→ コミット
- 宿題: `#[Fillable]` を今回触らなくていい理由
- README の「`due_date` は今はフォームから入力できない」を直す

## 2026-12-20
### やったこと
- 設計の復習を一問一答で 6 つ: MVC → CSRF → マスアサインメント → RESTful → 入力チェック → テスト
  - MVC: 追加ボタンからの流れ（ルート → `TaskController@store` → `Task` モデルで保存 → 一覧へリダイレクト → `index` → View）を説明できた。`Task` モデル＝`tasks` テーブルとやり取りする担当
  - 迷ったこと: `@csrf` を外しても送れた理由（`Sec-Fetch-Site` ヘッダー）、マスアサインメントの危険、`toggle` を専用 URL にした理由、サーバー側でチェックする理由 → 答えを確認して、自分の言葉で言い直せた
  - テストの 3 行（空のタイトルを POST → `title` のエラーを確認 → `tasks` が 0 件を確認）は全部説明できた

### 次にやること
- テストの続き（タスクを追加できる、一覧が表示される）
- テスト用 DB のファイル（`testing`）をどう扱うか決める

## 2026-12-17
### やったこと
- 復習クイズ: 空のタイトルを止めるのは `validate`、`#[Fillable]` は一括代入してよい属性を決める → 正解
- `php artisan make:test TaskTest --phpunit` でテストファイルを作り、最初の Feature Test を書いた
  - `test_title_is_required`: 空のタイトルを `/tasks` に POST → `assertSessionHasErrors('title')` → `assertDatabaseCount('tasks', 0)`
  - `use RefreshDatabase;` でテストのたびにテスト用 DB を空にする（いつもの `database.sqlite` のタスクは消えないことを確認）
  - テストでは CSRF のチェックが飛ばされる（`PreventRequestForgery` の `runningUnitTests()`）
  - 迷ったこと: `post` の 2 つ目に `''` や `'required|max:255'` を書いた、`assertSessionHasErrors` にテーブル名を書いた、テーブル名を忘れた → マイグレーションで確認して解決
- **PASS** 🎉 → わざと `required` を外すと FAILED（18 行目の `assertSessionHasErrors`）になることを確認し、元に戻した。テストは「知らないうちに壊したこと」に気づくためのもの

### 次にやること
- README を整える
- テスト用 DB のファイル（`testing`）をどう扱うか決める
- テストの続き（タスクを追加できる、一覧が表示される）

## 2026-12-14
### やったこと
- 1 か月ぶりに再開。今後の方針を整理した（公開して使ってもらい、改善し続ける。AI は率いる。機能をむやみに増やさない）→「🌱 次のロードマップ」を追加
  - README は、Claude の質問に答え、それを Claude が文章に整える形で作ることにした（「今は学習用」と正直に書き、今後の予定を軽く添える）
- 今日の開発は Feature Test に決めた（FormRequest、名前付きルートと比べて選んだ）
- 復習クイズ: 処理の順番（ルートの次はコントローラー → その中でモデル）、`validate` で止まって保存されない、`#[Fillable]` はマスアサインメント対策 → 忘れていたところを確認
- Feature Test の考え方: ブラウザでの確認をプログラムにやらせる。① 準備 ② 実行 ③ 確認 の 3 段階
  - 「タイトルが空だと保存されない」テストを日本語で考えた: 空のタイトルを `/tasks` に POST → `title` のエラーが返る ＋ DB のタスクが増えていない

### 次にやること
- `php artisan make:test TaskTest --phpunit` → テストを書く（最初に実行する前に、テスト用 DB がいつもの `database.sqlite` と別か確かめる）

## 2026-11-08
### やったこと
- 復習クイズ: 許可リストなしで `create` すると `MassAssignmentException` → 正解
- `Task.php` に `use ...\Attributes\Fillable;` と `#[Fillable(['title'])]` を書いた
  - 迷ったこと: `use` の `Attributes\` が抜けた、`User.php` の `name`・`email`・`password` をそのままコピーした → 修正
  - 「なぜモデルに書くのか」を質問 → テーブルのデータのルールなので M に書く、どこから `create` しても守られる
- `store` を `$validated = $request->validate([...]);` + `Task::create($validated);` に書き換え（3 行 → 1 行）
- ブラウザで追加と、空で送ったときのエラーを確認。`#[Fillable]` を外すと `MassAssignmentException` になることも確認して元に戻した
- `update` も `$validated` + `$task->update($validated);` に書き換え（`store` との違い: モデルそのものではなく、取り出した `$task` に頼む）。ブラウザで編集と空のエラーを確認
- 自分で解決したことを説明する練習: `find()` → `findOrFail()` の話を ①場面 ②起きたこと ③直し方 ④学び の順にまとめた

### 次にやること
- 作ったものを説明する練習を続ける

## 2026-11-02（続き）
### やったこと
- マスアサインメントの考え方: `Task::create($request->all())` だと、開発者ツールで足された `is_completed`（ユーザー登録なら `is_admin`）まで保存されてしまう → 許可リスト（`$fillable`）で防ぐ
- Laravel 13 では `User.php` のように `#[Fillable([...])]`（アトリビュート）でも書ける

## 2026-11-02
### やったこと
- 復習クイズ: CSRF の正しい説明（ログイン中の本人のブラウザから、意図しないリクエストを送らせる）→ 正解
- 技術を選んだ理由を整理 → **Week 1 完了**
  - PHP / Laravel は「サーバー側の仕組みも理解したい」から。SQLite・Tailwind・WSL は「標準の構成で作り切ることを優先した」と正直に言い、使ってみて分かった良さを自分の体験で付け足す形にした
  - WSL で速くなったのは「WSL を使ったから」ではなく「ファイルを WSL 側に置いたから」

### 次にやること
- Week 2: `$fillable` とマスアサインメント

## 2026-10-31
### やったこと
- 復習クイズ: `/tasks/5/edit` を開いたときの順番（ルート → C → M → V）→ 正解
- M・V・C を 1 行ずつ自分の言葉で言えた。分ける理由（見やすい、変更しやすい）も答えられた → Week 1 の「MVC」と「流れの説明」をクリア
- RESTful: 同じ URL をメソッドで区別していること、URL に動詞を入れない理由を確認 → クリア
  - 迷ったこと: `/tasks/{id}` を「どの id を変更するか」と答えた（→ URL は「どのタスクか」だけ、「変更」はメソッド）
- CSRF: なりすましのたとえ話 → 実験で `create.blade.php` の `@csrf` を外したら、**予想と違って追加できた**
  - Laravel 13 の `PreventRequestForgery` を読み、`Sec-Fetch-Site: same-origin` なら通すと分かった
  - curl で送ると 419 になることを確認。`@csrf` は戻した
  - ページのソースで `@csrf` が `<input type="hidden" name="_token" value="...">` になっていることを確認
  - 迷ったこと: CSRF を「別のサイトからログインしようとするなりすまし」と答えた → 穴埋めで整理できた
- Week 1 の知識チェック（MVC・RESTful・CSRF・サーバー側バリデーション）がすべて完了

### 次にやること
- 技術を選んだ理由を 1 文ずつ（PHP / Laravel、SQLite、Tailwind、WSL）→ Week 2 の `$fillable`

## 2026-10-26
### やったこと
- MVC をレストランにたとえて整理（受付＝ルート、店長＝C、倉庫係＝M、盛り付け係＝V）
- `/tasks` と `store` の流れを穴埋めで確認
  - 迷ったこと: ルートとコントローラーの順番を逆にした、`store` の中のどこが M か分からなかった（→ `new Task` と `save()`）

### 次にやること
- M・V・C を自分の言葉で 1 行ずつまとめる

## 2026-10-25
### やったこと
- Week 1: `edit` / `toggle` / `destroy` / `index` / `create` を自分の言葉で説明 → コントローラーの 7 メソッドをすべて説明できた
  - `edit` と `update` の違い（画面を見せる → `view`、DB を変える → `redirect`）
  - `toggle` に `$request` と `validate` がない理由（ユーザーの入力がないから）
  - 迷ったこと: `findOrFail` で「id を入れる」と言った（→ タスクまるごと）、`view` を「移動」と言った、`toggle` に `$request` がない理由を「DB を使わないから」と答えた、`create` を「新しく作る」と言った → すべて整理できた

### 次にやること
- 知識チェック: MVC → RESTful → CSRF

## 2026-10-24
### やったこと
- 理解を深めるロードマップを作成（機能追加より「説明できる」を優先、Udemy の講座を通しで見るより自分のコードで PHP を学び直す）
- Week 1 の 1 日目: `store` を 1 行ずつ自分の言葉で説明
  - `$request->input()` は「受け取る」、`redirect` は「開き直して」と伝える
  - 「コントローラーは本当に必要？」→ なくても動く（9/29 はルートに直接書いていた）が、整理のために分ける。リクエストごとの手順をまとめる係
- `update` を説明し、`store` との違い（`$id` と `findOrFail`、`new Task` がない）を言えた
- `validate([...])` の意味（ルール表＝連想配列でチェック、引っかかったら止まって元の画面へ）と、サーバー側でバリデーションする理由

### 次にやること
- `edit` / `toggle` / `destroy` を説明 → MVC・RESTful・CSRF の知識チェック

## 2026-10-18
### やったこと
- エージェントのプロフィール用に、制作物の紹介文（概要・技術スタック・開発内容）を作成
- `README.md` を Laravel の初期のものから、このアプリの紹介に書き換えた（機能、工夫した点、苦労した点、ルート一覧、テーブル設計、環境構築など）
- GitHub に公開: https://github.com/Chii09/todo-app（`gh` を導入、ブランチ名を `main` に変更）
  - WSL では `gh auth login` のブラウザが自動で開かない → 表示された 8 桁のコードを、Windows のブラウザで `https://github.com/login/device` に入力

### 次にやること
- MVP の後に何をやるか決める

## 2026-10-14
### やったこと
- 復習クイズ: `flex` は親に付ける（子に付けると 1 行を使って縦に積み重なる）
- 一覧の仕上げ: 「タスクを追加」ボタン（`<a>` + `inline-block mb-4`）、編集リンク（`text-blue-500 underline hover:text-blue-800`）、完了タスクに `<span @class(['line-through text-gray-400' => $task->is_completed])>`
- レッスン11: レイアウト。`php artisan make:component layout --view` で `components/layout.blade.php` を作り、骨組み + `{{ $slot }}` を置いた。各画面は `<x-layout>` で包む
- 追加・編集画面: `<x-layout>`、入力欄（`border border-gray-300 rounded px-3 py-1`）、フォームを `flex flex-col gap-2 items-start` で縦一列、赤いエラーメッセージ
- **ステップ9 完了 → MVP 完成 🎉**
  - つまずき: ボタンのクラスを `<a>` に付けるとき色だけ、hover がふだんと同じ、`@class` のキーと値が逆、レイアウトをコメントの中に貼った、`</body>` が 2 つ、`flex` だけで `flex-col` 忘れ

### 次にやること
- MVP の後に何をやるか決める

## 2026-10-13
### やったこと
- プロジェクトの目的・現在地を確認（MVP の機能はすべて完成、残りは見た目）
- ステップ9（見た目を整える）開始
  - `npm install` と `npm run dev` で Tailwind CSS（v4）を使える状態にした
  - `index.blade.php` を HTML の骨組み（`<!DOCTYPE html>`、`<head>`、`<body>`）で包み、`<head>` に `@vite(['resources/css/app.css'])` を書いた
  - レッスン10: CSS と Tailwind（クラス名は「何を-どれくらい」、数字 1 = 4px、色の濃さ 50〜950、`hover:`）
  - `<body class="p-6">`、`<h1 class="text-2xl font-bold mb-4">`、`<ul class="flex flex-col gap-2">`、`<li class="flex items-center gap-2">`、ボタンに色・余白・角丸・hover
  - つまずき: ボタンに `hover:` だけ付けた、`<ul flex flex-col gap-2>`（`class=` 忘れ）

### 次にやること
- 一覧の仕上げ（編集リンク、完了タスクに取り消し線、追加ボタン）→ 追加・編集画面にも骨組みと Tailwind

## 2026-10-11
### やったこと
- 復習クイズ: `<form>` に `method="POST"` がないと GET で送られ、`@method` は効かない
- ステップ8（削除）→ **ステップ8 完了**
  - `Route::delete('/tasks/{id}', ...)` と `destroy($id)`（findOrFail → `$task->delete()` → redirect）を 1 回で書けた
  - 一覧に削除ボタン（`method="POST"`、`@csrf`、`@method('DELETE')`）を付け、テスト用タスクで削除を確認
  - `$task = Task::findOrFail($id);` の意味を分解して整理した（URL の番号 → DB からタスクそのものを取り出す）
  - 迷ったこと: `delete.blade.php` が必要か（→ 画面を見せないので不要）、フォームを何から書くか（→ 切り替えボタンをコピーして 3 か所変える）

- 削除前の確認ダイアログ: `<form onsubmit="return confirm('本当に削除しますか？')">`
  - `confirm` は OK で true、キャンセルで false。`return` がないとキャンセルしても削除される
  - 属性（開始タグの中）は要素の設定、タグの間は中身。`onsubmit` はフォームの設定なので開始タグに書く
  - `" "` の中では `' '` を使う

### 次にやること
- ステップ9（Tailwind CSS で見た目を整える）

## 2026-10-09
### やったこと
- 日が空いたので復習: ルート → コントローラー → ビューの流れ、同じ URL を送り方（GET / POST）で区別、`@method('PUT')` が必要な理由
  - 同じ「送り方 + URL」を 2 回書くと、あとの方で上書きされる
- ステップ7（完了 / 未完了の切り替え）→ **ステップ7 完了**
  - `index.blade.php` で `@if ($task->is_completed)` を使い、完了したタスクに ✅ を表示
  - `Route::patch('/tasks/{id}/toggle', ...)` と `toggle($id)`（findOrFail → `!` で反対にする → save → redirect）
  - 一覧にフォーム（`method="POST"`、`@csrf`、`@method('PATCH')`、`action="/tasks/{{ $task->id }}/toggle"`）で切り替えボタンを付けた
  - PUT（全体を書き換え）と PATCH（一部だけ書き換え）の違い、`->` は「〜の」と読む
  - つまずき: `task.edit` の s 忘れ、`@if (is_completed)`、`@if` でタイトルまで囲んだ、`toggle` で `update` の形をまねて `$request->input('...')` と書いた、フォームを `<a>` の中に入れた、`method="POST"` 忘れ、`action` の `{id}` / `id`

### 次にやること
- ステップ8（削除）: `DELETE /tasks/{id}`、`destroy` メソッド、削除ボタン

## 2026-10-04
### やったこと
- 復習クイズ: `find()` が null を返す → エラーは次の行（`$task->title`）で出る、を確認
- `find` を `findOrFail` に変え、`/tasks/999/edit` が 404 になることを確認
- 編集フォーム: `edit` からビューに `$task` を渡し、`edit.blade.php` の `value="{{ $task->title }}"` でいまのタイトルを表示
- 更新: `Route::put('/tasks/{id}', ...)`、`@method('PUT')`、`action="/tasks/{{ $task->id }}"`、`update(Request $request, $id)`（findOrFail → validate → 書き換え → save → redirect）→ **ステップ6 完了**
  - HTML のフォームは GET / POST しか送れないので `@method('PUT')` を使う
  - つまずき: `valude` の打ち間違い、`/task/` の s 忘れ、`{{$task->{id}}}` や `{ $task->id }`（`{ }` の使い分け）、`update` で `$task` を取り出し忘れ、`edit.blade.php` に `@error` がなかった → すべて修正

- `{id}`（ルートの穴あき）/ `{{ }}`（Blade で値を出す）/ `{ }`（PHP の箱）の使い分けを復習クイズで確認
- 一覧の各タスクに `<a href="/tasks/{{ $task->id }}/edit">編集</a>` を付けた
  - つまずき: `{{ id }}` と書いた（`$task->` が必要）、`$tasks->id`（束ではなく 1 件の `$task`）、リンクを `<li>` の外に書いた → 修正

### 次にやること
- ステップ7（完了 / 未完了の切り替え）

## 2026-10-02
### やったこと
- 復習クイズ: `validate()` のキーは入力欄の `name`（`'title'`）→ 正解
- バリデーションのメッセージを日本語化 → **ステップ5 完了**
  - `php artisan lang:publish` で `lang/en/validation.php` を出し、メッセージ集の仕組み（`:attribute` `:max` の穴あき部分、fallback）を学んだ
  - `max` がチェック対象ごと（array / file / numeric / string）に分かれている理由を理解した
  - `lang/ja/validation.php` に `required` と `max.string` を自分で書き、`.env` を `APP_LOCALE=ja` に変更
  - `'attributes'` で `title` を「タイトル」と表示するようにした
  - つまずき: `max` のキーを `'array'` にした、`'attributes'` に値だけ書いた → 自分で修正
- VS Code の WSL モードでの拡張機能、bash での改行（`\`）を確認

- レッスン9: ルートパラメータ（ステップ6 開始）
  - `Route::get('/tasks/{id}/edit', ...)` と `edit($id)` を自分で書き、`Task::find($id)` → `return $task->title;` で URL の数字のタスクを表示できた
  - `/tasks/999/edit` で `Attempt to read property "title" on null` を確認 → `find()` は見つからないと null、`findOrFail()` なら 404 になることを学んだ
  - つまずき: ルートの書き方で手が止まった（既存のルートを 3 つの部分に分解して解決）、`edit` に `store` の `save()` / `redirect` をまねて書いた

### 次にやること
- `findOrFail` に書き換えて 404 を確認 → 編集フォーム（ビュー）→ `PUT /tasks/{id}` で更新

## 2026-10-01
### やったこと
- ブラウザの `/tasks/create` からタスク（スクワット100回）を追加し、DB に保存されて一覧に表示されることを確認 → **ステップ4 完了**
- 空のまま送信して `NOT NULL constraint failed: tasks.title` エラーを確認（マイグレーションのルールが DB を守った）
- レッスン8: バリデーション。`$request->validate(['title' => 'required|max:255'])` と `@error('title')` で、フォーム画面にエラーメッセージ（英語）を表示できた
  - つまずき: `validate([...])` の後の `;` 忘れ（エラーは次の行で報告される）、キーに入力欄の name ではなく表示用の文言を書いた
- 表示が遅い（約 4 秒）原因が「WSL から Windows 側のファイルを読む遅さ」と判明 → プロジェクトを `~/dev/todo-app` に引っ越し（約 0.3 秒に）

### 次にやること
- バリデーションのメッセージを日本語にする → ステップ5 完了

## 2026-09-30
### やったこと
- 復習クイズ: 連想配列でビューに変数を渡す仕組み、`{{ }}` のエスケープを確認
- レッスン6: コントローラー（クラス、メソッド、`public function`、namespace と use）
  - `php artisan make:controller TaskController` で作成し、`index` メソッドに一覧表示の処理を移した
  - ルートを `[TaskController::class, 'index']` に書き換えた → **ステップ3 完了**
  - つまずき: メソッドで包み忘れ、`App\Models\Task` の namespace、ルートのメソッド名の不一致 → すべて自分で修正

- ステップ4（追加）の実装
  - レッスン7: GET と POST の違い（GET で送ると入力内容が URL に付くことを実験で確認）、フォーム、`@csrf`
  - `GET /tasks/create`（`create` メソッド + `create.blade.php`）でフォーム画面を表示できた
  - `POST /tasks` と `store` メソッド（`new Task` → `$request->input('title')` → `save()` → `redirect('/tasks')`）を書いた。**ブラウザでの動作確認はまだ**
  - `new` の意味（設計図から実物を作る）、`::` と `->` の違いを学んだ

### 次にやること
- ブラウザからタスクを追加して動作確認 → 一覧に「追加」へのリンクを付ける → ステップ5（入力チェック）

## 2026-09-29
### やったこと
- 復習クイズ: カラム名・型・nullable を正しく答えられた。NULL と空文字・0 の違いを確認
- レッスン4: ルーティング（リクエストとレスポンス、`Route::get`、`php artisan serve`）
  - `/tasks` のルートを自分で追加し、文字列 → `Task::all()`（JSON）→ ビューの順に返してみた
- レッスン5: ビュー（Blade）
  - `resources/views/tasks/index.blade.php` を作成し、ルートから `['tasks' => Task::all()]` で渡したタスクを `@foreach` と `{{ }}` で一覧表示できた

### 次にやること
- コントローラーを作り、ルートの処理を引っ越す（ステップ3 完了）

## 2026-09-28
### やったこと
- WSL での作業方法を確認した（PowerShell で `wsl` と打って Ubuntu に入る）
- レッスン1: データベースの基本（テーブル / カラム / レコード / 型 / NULL / default / 主キー）
- レッスン2: PHP の基本（マイグレーションを読むのに必要な範囲）
- `php artisan make:model Task -m` で Task モデルとマイグレーションを作成した
- マイグレーションに title / description / due_date / is_completed を自分で書き、`php artisan migrate` で tasks テーブルを作成した
  - 最初はカラム名を `' '` で囲み忘れた → 修正済み
- VS Code に Poimandres テーマを設定した
- レッスン3: tinker で Eloquent を体験した（`new` + `save()` で追加、`find()` で取得、変更して `save()` で更新、`all()` で全件取得）
  - boolean は SQLite では 0/1 で保存されることを確認した
  - created_at / updated_at は自動で入り、更新すると updated_at だけが変わることを確認した
- `config/app.php` の timezone を `Asia/Tokyo` に変更した
- 進捗の確認方法を整えた（このファイルの構成を変更、`/start` と `/end` コマンドを追加）
  - Claude Code 起動時に `/start` `/end` のリマインダーが表示されるようにした
  - このファイルが OneDrive（`OneDrive/task-manager/PROGRESS.md`）に自動コピーされ、スマホで見られるようにした

### 次にやること
- ルーティングとビューの基本 → タスク一覧ページを作る

## 2026-09-27
### やったこと
- プロジェクトの現状を確認した（独自機能は未実装、コミット0件）
- `docs/PROGRESS.md` を作成し、CLAUDE.md に進捗記録のルールを追記した
- php.new で PHP 8.5 / Composer 2.8 を WSL に導入した
- 初回コミットを作成した
- Laravel Boost 2.10 を導入した（guidelines / skills / MCP）
  - CLAUDE.md は `@AGENTS.md` で読み込む形に変更、`.mcp.json` を WSL 用に修正
- DB を SQLite に切り替えた
- 進め方を決めた: コードは自分で書き、Claude は解説・ヒント・レビュー担当（Claude が先に書いた Todo コードは破棄した）
