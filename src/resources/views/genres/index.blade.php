<p><a href="/books">蔵書一覧</a> ・ <a href="/genres">ジャンル一覧</a> ・ <a href="/on-loan">いま貸出中の本</a> ・ <a href="/loans">自分の貸出</a></p>

<h1>ジャンル一覧</h1>

<table border="1">
  <tr><th>ジャンル</th><th>冊数</th></tr>
  @foreach ($genres as $genre)
    <tr><td>{{ $genre->name }}</td><td>{{ $genre->book_count }}冊</td></tr>
  @endforeach
</table>
