<?php

namespace Tests\Feature;

use Tests\TestCase;

// Case3：「借りる」を押すとエラー画面になる（problem.md の Case3）
class Case3Test extends TestCase
{
    public function test_借りると14日後の返却期限で記録され_自分の貸出に出る(): void
    {
        $this->seed();
        $suzuki = $this->user('suzuki@example.com');
        $book = $this->book('こころ');

        $this->actingAs($suzuki)->post('/loans', ['book_id' => $book->id])->assertRedirect('/loans');

        $this->assertDatabaseHas('loans', ['user_id' => $suzuki->id, 'book_id' => $book->id, 'returned_at' => null]);
        $loanId = $suzuki->loans()->whereNull('returned_at')->value('id');
        $this->assertSame(now()->addDays(14)->toDateString(), $this->dueOn($loanId));

        $response = $this->actingAs($suzuki)->get('/loans');
        $response->assertSee('こころ');
        $response->assertSee(now()->addDays(14)->toDateString());
    }

    public function test_借りた本は貸出中になる(): void
    {
        $this->seed();
        $book = $this->book('走れメロス');

        $this->actingAs($this->user('suzuki@example.com'))->post('/loans', ['book_id' => $book->id])->assertRedirect('/loans');

        $this->assertSeeCompact($this->get("/books/{$book->id}"), '状態：貸出中');
    }
}
