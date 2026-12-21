<?php

namespace Tests\Feature;

use Tests\TestCase;

// Case4：自分の貸出の返却期限が、知らないうちに延びている（problem.md の Case4）
class Case4Test extends TestCase
{
    public function test_ほかの人の貸出は延長できず_返却期限は変わらない(): void
    {
        $this->seed();
        $loanId = $this->user('tanaka@example.com')->loans()->whereNull('returned_at')->value('id');
        $before = $this->dueOn($loanId);

        $response = $this->actingAs($this->user('sato@example.com'))->put("/loans/{$loanId}/extend");

        $this->assertContains($response->status(), [403, 404], 'ほかの人の貸出への延長は 403（か 404）で止めてください');
        $this->assertSame($before, $this->dueOn($loanId));
    }
}
