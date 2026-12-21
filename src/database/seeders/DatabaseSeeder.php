<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// 見本のデータ。php artisan migrate --seed で入る（テストの一部もこのデータを使う）
class DatabaseSeeder extends Seeder
{
    private const GENRES = ['小説', 'ミステリー', 'エッセイ', '児童文学', '詩集'];

    // タイトル・著者・棚・出版年・ジャンル
    private const BOOKS = [
        ['坊っちゃん', '夏目 漱石', 'A', 1906, ['小説']],
        ['吾輩は猫である', '夏目 漱石', 'A', 1905, ['小説']],
        ['こころ', '夏目 漱石', 'A', 1914, ['小説']],
        ['羅生門', '芥川 龍之介', 'B', 1915, ['小説']],
        ['蜘蛛の糸', '芥川 龍之介', 'B', 1918, ['小説', '児童文学']],
        ['走れメロス', '太宰 治', 'B', 1940, ['小説']],
        ['銀河鉄道の夜', '宮沢 賢治', 'C', 1934, ['小説', '児童文学']],
        ['注文の多い料理店', '宮沢 賢治', 'C', 1924, ['児童文学']],
        ['D坂の殺人事件', '江戸川 乱歩', 'D', 1925, ['小説', 'ミステリー']],
        ['人間椅子', '江戸川 乱歩', 'D', 1925, ['ミステリー']],
        ['半七捕物帳', '岡本 綺堂', 'D', 1917, ['ミステリー']],
        ['柿の種', '寺田 寅彦', 'E', 1933, ['エッセイ']],
    ];

    // 名前・メールアドレス（パスワードはどれも password123）
    private const USERS = [
        ['田中 さくら', 'tanaka@example.com'],
        ['佐藤 健', 'sato@example.com'],
        ['鈴木 美咲', 'suzuki@example.com'],
    ];

    // 借りた人・本・返却期限（今日から何日後か）・返した日（今日から何日前か。null はまだ返していない）
    private const LOANS = [
        ['tanaka@example.com', '坊っちゃん', 5, null],
        ['sato@example.com', '羅生門', 3, null],
        ['sato@example.com', '銀河鉄道の夜', 10, null],
        ['tanaka@example.com', 'こころ', -20, 22],
        ['suzuki@example.com', '坊っちゃん', -40, 45],
        ['suzuki@example.com', 'D坂の殺人事件', -10, 12],
        ['sato@example.com', '坊っちゃん', -60, 61],
    ];

    public function run(): void
    {
        foreach (self::GENRES as $name) {
            Genre::create(['name' => $name]);
        }

        foreach (self::BOOKS as [$title, $author, $shelf, $year, $genres]) {
            $book = Book::create(['title' => $title, 'author' => $author, 'shelf' => $shelf, 'published_year' => $year]);
            $book->genres()->attach(Genre::whereIn('name', $genres)->pluck('id'));
        }

        foreach (self::USERS as [$name, $email]) {
            User::create(['name' => $name, 'email' => $email, 'password' => 'password123']);
        }

        foreach (self::LOANS as [$email, $title, $dueIn, $returnedAgo]) {
            DB::table('loans')->insert([
                'user_id' => User::where('email', $email)->value('id'),
                'book_id' => Book::where('title', $title)->value('id'),
                'due_on' => now()->addDays($dueIn)->toDateString(),
                'returned_at' => $returnedAgo === null ? null : now()->subDays($returnedAgo),
                'created_at' => now()->subDays(14 - $dueIn),
                'updated_at' => now(),
            ]);
        }
    }
}
