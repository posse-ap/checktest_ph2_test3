<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class GenreController extends Controller
{
    public function index()
    {
        // ジャンルごとの本の冊数
        $genres = DB::select('
            SELECT g.name, COUNT(*) AS book_count
            FROM genres g
            JOIN book_genre bg ON bg.genre_id = g.id
            GROUP BY g.id, g.name
            ORDER BY g.id
        ');

        return view('genres.index', ['genres' => $genres]);
    }
}
