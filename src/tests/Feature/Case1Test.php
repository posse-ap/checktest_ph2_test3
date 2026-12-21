<?php

namespace Tests\Feature;

use Tests\TestCase;

// Case1：「いま貸出中の本」が空のまま（problem.md の Case1）
class Case1Test extends TestCase
{
    public function test_まだ返されていない本が返却期限の近い順に出る(): void
    {
        $this->seed();

        $response = $this->get('/on-loan');

        $response->assertOk();
        $response->assertDontSee('いま貸出中の本はありません');
        $response->assertSeeInOrder(['羅生門', '坊っちゃん', '銀河鉄道の夜']);
        $this->assertSeeCompact($response, '羅生門 '.now()->addDays(3)->toDateString());
        $this->assertSeeCompact($response, '坊っちゃん '.now()->addDays(5)->toDateString());
        $this->assertSeeCompact($response, '銀河鉄道の夜 '.now()->addDays(10)->toDateString());
    }

    public function test_返された本は出ない(): void
    {
        $this->seed();

        $response = $this->get('/on-loan');

        $response->assertOk();
        $response->assertSee('羅生門');
        $response->assertDontSee('こころ');
        $response->assertDontSee('D坂の殺人事件');
        $this->assertSame(1, substr_count($this->compactText($response), '坊っちゃん'), '坊っちゃんは、いま借りられている1件だけが出るはずです');
    }
}
