<?php

namespace Tests\Feature;

use Tests\TestCase;

// Case2：ジャンル一覧に、本のないジャンルが出ない（problem.md の Case2）
class Case2Test extends TestCase
{
    public function test_本が0冊のジャンルも0冊と出て_ほかの冊数は変わらない(): void
    {
        $this->seed();

        $response = $this->get('/genres');

        $response->assertOk();
        $response->assertSeeInOrder(['小説', 'ミステリー', 'エッセイ', '児童文学', '詩集']);
        $this->assertSeeCompact($response, '詩集 0冊');
        $this->assertSeeCompact($response, '小説 8冊');
        $this->assertSeeCompact($response, 'ミステリー 3冊');
        $this->assertSeeCompact($response, 'エッセイ 1冊');
        $this->assertSeeCompact($response, '児童文学 3冊');
    }
}
