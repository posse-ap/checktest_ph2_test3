<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        // ログイン中のユーザーが、いま借りている本（まだ返していない記録）を、返却期限の近い順に
        $loans = $request->user()->loans()
            ->with('book')
            ->whereNull('returned_at')
            ->orderBy('due_on')
            ->orderBy('id')
            ->get();

        return view('loans.index', ['loans' => $loans]);
    }

    public function store(Request $request)
    {
        $request->validate(
            ['book_id' => 'required|exists:books,id'],
            ['book_id.*' => '本を一覧から選んでください']
        );

        $book = Book::find($request->input('book_id'));
        // まだ返されていない記録があれば、いまはほかの人が借りている
        if ($book->loans()->whereNull('returned_at')->exists()) {
            return back()->withErrors(['book_id' => 'この本はいま貸出中です']);
        }

        // user_id はフォームから受け取らず、ログイン中のユーザーの id が入る。返却期限は今日から14日後
        $request->user()->loans()->create([
            'book_id' => $book->id,
            'due_on' => now()->addDays(14)->toDateString(),
        ]);

        return redirect('/loans');
    }

    public function extend(Loan $loan)
    {
        // 返却期限を7日延ばす
        $loan->update(['due_on' => $loan->due_on->addDays(7)->toDateString()]);

        return redirect('/loans');
    }

    public function returnBook(Loan $loan)
    {
        // 借りた本人でなければ 403 で止める（LoanPolicy の update）
        Gate::authorize('update', $loan);
        $loan->update(['returned_at' => now()]);

        return redirect('/loans');
    }
}
