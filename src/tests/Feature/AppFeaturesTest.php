<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

// バグ報告とは関係なく、いまちゃんと動いている機能のテスト。直したあとも通ったままにする
class AppFeaturesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_蔵書一覧に本とジャンルと貸出回数が出る(): void
    {
        $response = $this->get('/books');

        $response->assertOk();
        $response->assertSeeInOrder(['坊っちゃん', '吾輩は猫である', 'こころ', '羅生門', '柿の種']);
        $this->assertSeeCompact($response, '坊っちゃん 夏目 漱石 小説 3回');
        $this->assertSeeCompact($response, '注文の多い料理店 宮沢 賢治 児童文学 0回');
        $this->assertSeeCompact($response, '人間椅子 江戸川 乱歩 ミステリー 0回');
    }

    public function test_タイトルか著者で検索でき_記号を入れてもエラーにならない(): void
    {
        $byTitle = $this->get('/books?'.http_build_query(['q' => '鉄道']));
        $byTitle->assertSee('銀河鉄道の夜');
        $byTitle->assertDontSee('羅生門');

        $byAuthor = $this->get('/books?'.http_build_query(['q' => '乱歩']));
        $byAuthor->assertSee('D坂の殺人事件');
        $byAuthor->assertSee('人間椅子');
        $byAuthor->assertDontSee('坊っちゃん');

        $this->get('/books?'.http_build_query(['q' => "' OR '1'='1"]))->assertOk()->assertSee('当てはまる本はありません');
    }

    public function test_本の詳細に貸出中か貸出可かが出る(): void
    {
        $this->assertSeeCompact($this->get('/books/'.$this->book('坊っちゃん')->id)->assertOk(), '状態：貸出中');
        $this->assertSeeCompact($this->get('/books/'.$this->book('こころ')->id)->assertOk(), '状態：貸出可');
    }

    public function test_ジャンル一覧に本のあるジャンルの冊数が出る(): void
    {
        $response = $this->get('/genres');

        $response->assertOk();
        $this->assertSeeCompact($response, '小説 8冊');
        $this->assertSeeCompact($response, 'ミステリー 3冊');
        $this->assertSeeCompact($response, '児童文学 3冊');
    }

    public function test_ユーザー登録とログインとログアウト(): void
    {
        $this->post('/register', [
            'name' => '山田 花子',
            'email' => 'hanako@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/loans');
        $this->assertAuthenticated();
        $this->assertStringStartsWith('$2y$', User::where('email', 'hanako@example.com')->value('password'));

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', ['email' => 'tanaka@example.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors(['email' => 'メールアドレスかパスワードが違います']);
        $this->post('/login', ['email' => 'tanaka@example.com', 'password' => 'password123'])->assertRedirect('/loans');
        $this->assertAuthenticatedAs($this->user('tanaka@example.com'));
    }

    public function test_ログインしていないと自分の貸出は開けない(): void
    {
        $this->get('/loans')->assertRedirect('/login');
        $this->post('/loans', ['book_id' => $this->book('こころ')->id])->assertRedirect('/login');
    }

    public function test_自分の貸出には自分がいま借りている本だけが返却期限の順に出る(): void
    {
        $response = $this->actingAs($this->user('sato@example.com'))->get('/loans');

        $response->assertOk();
        $response->assertSee('佐藤 健さんの貸出');
        $response->assertSeeInOrder(['羅生門', '銀河鉄道の夜']);
        $response->assertDontSee('坊っちゃん');
    }

    public function test_存在しない本と貸出中の本は借りられない(): void
    {
        $suzuki = $this->user('suzuki@example.com');

        $this->actingAs($suzuki)->post('/loans', ['book_id' => 9999])
            ->assertSessionHasErrors(['book_id' => '本を一覧から選んでください']);
        $this->actingAs($suzuki)->from('/books/'.$this->book('坊っちゃん')->id)
            ->post('/loans', ['book_id' => $this->book('坊っちゃん')->id])
            ->assertSessionHasErrors(['book_id' => 'この本はいま貸出中です']);

        $this->assertSame(0, $suzuki->loans()->whereNull('returned_at')->count());
    }

    public function test_返すのは借りた本人だけで_ほかの人は403(): void
    {
        $tanaka = $this->user('tanaka@example.com');
        $loanId = $tanaka->loans()->whereNull('returned_at')->value('id');

        $this->actingAs($this->user('sato@example.com'))->put("/loans/{$loanId}/return")->assertForbidden();
        $this->assertNull(DB::table('loans')->where('id', $loanId)->value('returned_at'));

        $this->actingAs($tanaka)->put("/loans/{$loanId}/return")->assertRedirect('/loans');
        $this->assertNotNull(DB::table('loans')->where('id', $loanId)->value('returned_at'));
        $this->assertSeeCompact($this->actingAs($tanaka)->get('/books/'.$this->book('坊っちゃん')->id), '状態：貸出可');
    }

    public function test_本人が延長すると返却期限が7日延びる(): void
    {
        $tanaka = $this->user('tanaka@example.com');
        $loanId = $tanaka->loans()->whereNull('returned_at')->value('id');

        $this->actingAs($tanaka)->put("/loans/{$loanId}/extend")->assertRedirect('/loans');

        $this->assertSame(now()->addDays(12)->toDateString(), $this->dueOn($loanId));
    }
}
