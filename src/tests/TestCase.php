<?php

namespace Tests;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use RuntimeException;

// テストの土台。このファイルは書き換えないでください（採点のときは配ったときのものに戻して流します）
abstract class TestCase extends BaseTestCase
{
    // テストを流し始めるときに、テスト用のデータベースを作り直す。テストごとの変更は、そのテストが終わると取り消される
    use RefreshDatabase;

    protected function beforeRefreshingDatabase()
    {
        $connection = DB::connection();
        if ($connection->getDriverName() === 'pgsql' && ! str_ends_with($connection->getDatabaseName(), '_test')) {
            throw new RuntimeException("テスト用ではないデータベース {$connection->getDatabaseName()} を作り直しそうになったので止めました。php artisan test は src/phpunit.xml の設定で流してください");
        }
    }

    protected function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    protected function book(string $title): Book
    {
        return Book::where('title', $title)->firstOrFail();
    }

    protected function makeUser(string $name, string $email): User
    {
        return User::factory()->create(['name' => $name, 'email' => $email]);
    }

    protected function makeBook(string $title, string $author, array $genres = []): Book
    {
        $book = Book::create(['title' => $title, 'author' => $author, 'shelf' => 'A', 'published_year' => 1920]);
        foreach ($genres as $name) {
            $book->genres()->attach(Genre::firstOrCreate(['name' => $name])->id);
        }

        return $book;
    }

    // 貸し出しの記録を作る（アプリの画面を通さずに入れる）。返した日時が null ならまだ返していない
    protected function makeLoan(User $user, Book $book, string $dueOn, ?string $returnedAt = null): int
    {
        return DB::table('loans')->insertGetId([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'due_on' => $dueOn,
            'returned_at' => $returnedAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function dueOn(int $loanId): string
    {
        return substr((string) DB::table('loans')->where('id', $loanId)->value('due_on'), 0, 10);
    }

    // そのページを開くあいだに実行された SQL の本数
    protected function countQueries(string $uri): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get($uri)->assertOk();
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();
        DB::flushQueryLog();

        return $count;
    }

    // 画面の文字から HTML のタグと空白・改行を取り除いたもの。見た目の整え方に関係なく、文字の並びだけを確かめる
    protected function compactText(TestResponse $response): string
    {
        $text = html_entity_decode(strip_tags($response->getContent()), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return preg_replace('/\s+/u', '', $text);
    }

    protected function assertSeeCompact(TestResponse $response, string $expected): void
    {
        $this->assertStringContainsString(
            preg_replace('/\s+/u', '', $expected),
            $this->compactText($response),
            "画面の文字（タグと空白を除いたもの）に「{$expected}」が見つかりません"
        );
    }

    protected function assertDontSeeCompact(TestResponse $response, string $unexpected): void
    {
        $this->assertStringNotContainsString(
            preg_replace('/\s+/u', '', $unexpected),
            $this->compactText($response),
            "画面の文字（タグと空白を除いたもの）に「{$unexpected}」が出ています"
        );
    }
}
