# PH2 第3回チェックテスト（実技）

POSSE図書館の貸し出しアプリのバグを直すテストです。問題は「problem.md」、アプリの作りは「app-overview.md」にあります。

このフォルダの中身

| ファイル | 中身 |
|---|---|
| problem.md | 45分で取り組む問題（バグ報告 Case1〜5） |
| app-overview.md | 画面・コード・テーブル・見本のデータ・ログインできるユーザー |
| compose.yaml・docker/ | 開発環境（時間割アプリと同じ nginx・PHP・PostgreSQL の3つのコンテナ） |
| src/ | アプリ本体（Laravel） |

## コマンドを打つ場所

コマンドは、Mac ならターミナル、Windows なら PowerShell・コマンドプロンプト・Git Bash のどれでも、同じものを1行ずつ打ちます。どれも、このフォルダ（compose.yaml のあるフォルダ）に移ってから打ちます。

Windows で zip を「すべて展開」すると、`ph2-checktest3` フォルダの中に、もう1つ `ph2-checktest3` フォルダができることがあります。compose.yaml があるほうのフォルダに移ります。

## 環境構築（45分が始まる前に済ませる）

Docker Desktop（Mac は OrbStack でも構いません）を起動してから、このフォルダで次の3つを順に打ちます。時間割アプリの環境とは別のもので、同時に動かしてもぶつかりません（ブラウザで開くポートは 8081）。

1. コンテナを作って起動する（初回は数分かかる）

```
docker compose up -d --build
```

2. Laravel が使うパッケージを入れる（数分かかることがある）

```
docker compose exec app composer install
```

3. テーブルを作り、見本のデータを入れる

```
docker compose exec app php artisan migrate --seed
```

ブラウザで http://localhost:8081/books を開き、本が12冊並べば準備はできています。

続けて、テストが流れることを確かめます。

```
docker compose exec app php artisan test
```

最後に `Tests: 8 failed, 10 passed` と出れば、それが始める前の正しい状態です。落ちている8本が Case1〜5 のテストで、通っている10本はほかの機能のテスト（AppFeaturesTest）です。

設定は compose.yaml で渡しているので、`.env` を作る手順はありません。テストは開発用とは別のデータベース（library_test）で流れるので、テストを流してもブラウザで見ているデータは消えません。

Windows の PC では、コンテナから src/ のファイルを読み書きするのが遅く、composer install に数分、テストに数十秒かかることがあります。止まって見えても、次のコマンドを打てる状態に戻るまで待ちます。

## テストを流すコマンド

| 流すテスト | コマンド |
|---|---|
| Case1 のテスト | `docker compose exec app php artisan test --filter=Case1Test` |
| Case2 のテスト | `docker compose exec app php artisan test --filter=Case2Test` |
| Case3 のテスト | `docker compose exec app php artisan test --filter=Case3Test` |
| Case4 のテスト | `docker compose exec app php artisan test --filter=Case4Test` |
| Case5 のテスト | `docker compose exec app php artisan test --filter=Case5Test` |
| ほかの機能のテスト（AppFeaturesTest） | `docker compose exec app php artisan test --filter=AppFeaturesTest` |
| 全部のテスト | `docker compose exec app php artisan test` |

Case ごとのコマンドは、problem.md の各 Case にも書いてあります。

## うまくいかないとき

- `no configuration file provided: not found` と出る：compose.yaml のないフォルダで打っています。compose.yaml のあるフォルダに移ってから、もう一度打ちます
- `port is already allocated` と出る：ほかのアプリが 8081 番を使っています。そのアプリを止めるか、compose.yaml の `"8081:80"` を `"8082:80"` などに変えて、もう一度 `docker compose up -d` を打ちます
- `migrate --seed` で、データベースにつながらないというエラーが出る：起動の直後はデータベースの準備がまだのことがあります。数秒待って、もう一度打ちます
- 見本のデータを最初の状態に戻したい：`docker compose exec app php artisan migrate:fresh --seed`
- テストで `database "library_test" does not exist` と出る：`docker compose down -v` でデータベースを消してから、環境構築の1からやり直します

## 採点（45分が終わったら）

ペアで、オンラインで採点します。運営から採点のコマンド（`grading` フォルダ）と採点シートが配られます。採点のコマンドは、あなたが自分の PC で打ちます。

1. `grading` フォルダを、このフォルダの `src/` の中に入れる（`src/grading/grade.php` ができる）
2. 画面共有で、ターミナルをペアの相手に見せる
3. このフォルダで、次のコマンドを打つ

```
docker compose exec app php grading/grade.php
```

結果の先頭に「採点のファイルの指紋」が、その下に Case ごとの ○/× と点、合計が出ます。相手が、指紋が採点シートの値と同じかを確かめ、○ になった Case を採点フォームに入れます。進め方は採点シートにあります。

## 片付け（採点が終わったあと）

```
docker compose down -v
```

コンテナとデータベースのデータが消えます（このフォルダのファイルは残ります）。
