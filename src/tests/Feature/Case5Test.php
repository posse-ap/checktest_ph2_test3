<?php

namespace Tests\Feature;

use Tests\TestCase;

// Case5：蔵書一覧で、SQL が本の数だけ実行される（problem.md の Case5）
class Case5Test extends TestCase
{
    public function test_本が増えても蔵書一覧のSQLの本数は変わらない(): void
    {
        $this->seed();
        $before = $this->countQueries('/books');

        $this->makeBook('高瀬舟', '森 鷗外', ['小説']);
        $this->makeBook('山月記', '中島 敦', ['小説']);
        $this->makeBook('檸檬', '梶井 基次郎', ['小説']);
        $after = $this->countQueries('/books');

        $this->assertSame($before, $after, "本が12冊のとき {$before} 本、15冊のとき {$after} 本でした");
    }

    public function test_ジャンルと貸出回数は今までどおり出る(): void
    {
        $this->seed();
        $this->makeBook('高瀬舟', '森 鷗外', ['小説']);

        $response = $this->get('/books');

        $response->assertOk();
        $this->assertSeeCompact($response, '坊っちゃん 夏目 漱石 小説 3回');
        $this->assertSeeCompact($response, '高瀬舟 森 鷗外 小説 0回');
        $this->assertLessThanOrEqual(5, $this->countQueries('/books'), '本が13冊のとき、蔵書一覧の SQL が5本より多く実行されています');
    }
}
