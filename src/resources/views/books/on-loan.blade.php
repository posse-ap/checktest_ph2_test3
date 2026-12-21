<p><a href="/books">蔵書一覧</a> ・ <a href="/genres">ジャンル一覧</a> ・ <a href="/on-loan">いま貸出中の本</a> ・ <a href="/loans">自分の貸出</a></p>

<h1>いま貸出中の本</h1>

@if (count($loans) === 0)
  <p>いま貸出中の本はありません</p>
@else
  <table border="1">
    <tr><th>タイトル</th><th>返却期限</th></tr>
    @foreach ($loans as $loan)
      <tr><td>{{ $loan->title }}</td><td>{{ $loan->due_on }}</td></tr>
    @endforeach
  </table>
@endif
