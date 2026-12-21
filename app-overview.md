# アプリの概要：POSSE図書館の貸し出しアプリ

本を探し、ログインして借り、返すアプリです。作りは時間割アプリと同じ（Laravel 12・PostgreSQL・Docker）で、http://localhost:8081 で開きます。ファイルはどれも `src/` の中にあります。

## 画面とコード

ルートは `routes/web.php`、コントローラーは `app/Http/Controllers/`、ビューは `resources/views/` にあります。＊のページは、ログインせずに開くと /login に移ります。

| URL | コントローラー@メソッド | ビュー | 中身 |
|---|---|---|---|
| `GET /books` | BookController@index | books/index | 蔵書一覧（タイトル・著者・ジャンル・貸出回数）と検索。一番下に、このページで実行した SQL の本数 |
| `GET /books/{book}` | BookController@show | books/show | 本の詳細と状態（貸出中・貸出可）。ログイン中で貸出可なら「借りる」ボタン |
| `GET /on-loan` | BookController@onLoan | books/on-loan | いま貸出中の本（タイトル・返却期限） |
| `GET /genres` | GenreController@index | genres/index | ジャンル一覧（ジャンル名・冊数） |
| `/register` `/login` `/logout` | AuthController | auth/ の中 | ユーザー登録・ログイン・ログアウト |
| `GET /loans` ＊ | LoanController@index | loans/index | 自分がいま借りている本（返却期限の近い順）と「延長」「返す」ボタン |
| `POST /loans` ＊ | LoanController@store | — | 本を借りる（返却期限は14日後） |
| `PUT /loans/{loan}/extend` ＊ | LoanController@extend | — | 返却期限を7日延ばす |
| `PUT /loans/{loan}/return` ＊ | LoanController@returnBook | — | 返す |

## テーブルとリレーション

テーブルは `database/migrations/`、モデルは `app/Models/` にあります。

| テーブル | 列 | モデルとリレーション |
|---|---|---|
| users | id・name・email・password など | User：loans（自分の貸し出しの記録） |
| books | id・title・author・shelf（棚）・published_year | Book：genres・loans（この本の貸し出しの記録） |
| genres | id・name | Genre：books |
| book_genre | book_id・genre_id | books と genres の多対多の中間テーブル |
| loans | id・user_id・book_id・due_on（返却期限）・returned_at（返した日時）・created_at・updated_at | Loan：user・book |

loans の1行が1回の貸し出しです。返したあとも行は残り、returned_at に返した日時が入ります（NULL の行は、まだ返していない＝貸出中）。蔵書一覧の「貸出回数」は、返したものも含めて、これまでに貸し出された回数です。

## 見本のデータとログインできるユーザー（`php artisan migrate --seed` で入る）

- 本12冊（夏目漱石・宮沢賢治・江戸川乱歩など）。ジャンル5つ（小説・ミステリー・エッセイ・児童文学・詩集。詩集の本はまだない）
- 貸し出しの記録7件（日付はデータを入れた日が基準）。まだ返していないのは3件（田中さんの『坊っちゃん』、佐藤さんの『羅生門』『銀河鉄道の夜』）
- ユーザー：田中 さくら（tanaka@example.com）・佐藤 健（sato@example.com）・鈴木 美咲（suzuki@example.com）。パスワードはどれも `password123`
