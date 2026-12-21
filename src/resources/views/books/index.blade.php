<p><a href="/books">蔵書一覧</a> ・ <a href="/genres">ジャンル一覧</a> ・ <a href="/on-loan">いま貸出中の本</a> ・ <a href="/loans">自分の貸出</a></p>

<h1>蔵書一覧</h1>

<form method="GET" action="/books">
  <input name="q" value="{{ $q }}" placeholder="タイトル・著者">
  <button>検索</button>
</form>

@if (count($books) === 0)
  <p>当てはまる本はありません</p>
@else
  <table border="1">
    <tr><th>タイトル</th><th>著者</th><th>ジャンル</th><th>貸出回数</th></tr>
    @foreach ($books as $book)
      <tr>
        <td><a href="/books/{{ $book->id }}">{{ $book->title }}</a></td>
        <td>{{ $book->author }}</td>
        <td>
          @foreach ($book->genres as $genre)
            {{ $genre->name }}
          @endforeach
        </td>
        <td>{{ count($book->loans) }}回</td>
      </tr>
    @endforeach
  </table>
@endif

<p>このページで実行した SQL：{{ count(DB::getQueryLog()) }}本</p>
