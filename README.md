# PH2 第3回チェックテスト（実技）

POSSE図書館の貸し出しアプリのバグを直すテストです。問題は「問題.md」、アプリの作りは「アプリの概要.md」にあります。

このフォルダの中身

| ファイル | 中身 |
|---|---|
| 問題.md | 45分で取り組む問題（バグ報告 Case1〜5） |
| アプリの概要.md | 画面・コード・テーブル・見本のデータ・ログインできるユーザー |
| compose.yaml・docker/ | 開発環境（時間割アプリと同じ nginx・PHP・PostgreSQL の3つのコンテナ） |
| src/ | アプリ本体（Laravel） |

## 環境構築（45分が始まる前に済ませる）

Docker Desktop を起動してから、このフォルダで順に打ちます。時間割アプリの環境とは別のもので、同時に動かしてもぶつかりません（ブラウザで開くポートは 8081）。

```bash
# 1. コンテナを作って起動する（初回は数分かかる）
docker compose up -d --build

# 2. Laravel が使うパッケージを入れる
docker compose exec app composer install

# 3. テーブルを作り、見本のデータを入れる
docker compose exec app php artisan migrate --seed
```

ブラウザで http://localhost:8081/books を開き、本が12冊並べば準備はできています。

続けて、テストが流れることを確かめます。

```bash
docker compose exec app php artisan test
```

最後に `Tests: 8 failed, 10 passed` と出れば、それが始める前の正しい状態です。落ちている8本が Case1〜5 のテストで、通っている10本はほかの機能のテスト（AppFeaturesTest）です。

設定は compose.yaml で渡しているので、`.env` を作る手順はありません。テストは開発用とは別のデータベース（library_test）で流れるので、テストを流してもブラウザで見ているデータは消えません。

## うまくいかないとき

- `port is already allocated` と出る：ほかのアプリが 8081 番を使っています。そのアプリを止めるか、compose.yaml の `"8081:80"` を `"8082:80"` などに変えて、もう一度 `docker compose up -d` します
- `migrate --seed` で、データベースにつながらないというエラーが出る：起動の直後はデータベースの準備がまだのことがあります。数秒待って、もう一度打ちます
- 見本のデータを最初の状態に戻したい：`docker compose exec app php artisan migrate:fresh --seed`
- テストで `database "library_test" does not exist` と出る：`docker compose down -v` でデータベースを消してから、環境構築の1からやり直します

## 採点（45分が終わったら）

ペアで採点します。運営から採点のコマンド（`grading` フォルダ）と採点シートが配られます。

1. `grading` フォルダを、このフォルダの `src/` の中に入れる（`src/grading/grade.php` ができる）
2. ペアの相手が、あなたの PC のこのフォルダで次を打つ

```bash
docker compose exec app php grading/grade.php
```

採点シートの20項目ごとに ○/× と合計が出ます。相手がそれを採点表に入れます。進め方は採点シートにあります。

## 片付け（採点が終わったあと）

```bash
docker compose down -v
```

コンテナとデータベースのデータが消えます（このフォルダのファイルは残ります）。
