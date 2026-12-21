<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        // このページを出すまでに実行した SQL を数える（ページの一番下に本数を出す）
        DB::enableQueryLog();

        $q = $request->query('q', '');
        $query = Book::orderBy('id');

        // タイトルか著者の部分一致。打たれた文字は SQL の文には入れず、値として別に渡す
        if ($q !== '') {
            $query->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")->orWhere('author', 'like', "%{$q}%");
            });
        }

        $books = $query->get();

        return view('books.index', ['books' => $books, 'q' => $q]);
    }

    public function show(Book $book)
    {
        // returned_at が NULL の記録（まだ返していない貸し出し）があれば、いまは貸出中
        $onLoan = $book->loans()->whereNull('returned_at')->exists();

        return view('books.show', ['book' => $book, 'onLoan' => $onLoan]);
    }

    public function onLoan()
    {
        // まだ返されていない本を、返却期限の近い順に。借りている人の名前は出さない
        $loans = DB::select('
            SELECT b.title, l.due_on
            FROM loans l
            JOIN books b ON l.book_id = b.id
            WHERE l.returned_at = NULL
            ORDER BY l.due_on, l.id
        ');

        return view('books.on-loan', ['loans' => $loans]);
    }
}
