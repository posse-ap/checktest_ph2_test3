<p><a href="/books">蔵書一覧</a> ・ <a href="/genres">ジャンル一覧</a> ・ <a href="/on-loan">いま貸出中の本</a> ・ <a href="/loans">自分の貸出</a></p>

<h1>{{ auth()->user()->name }}さんの貸出</h1>

<form method="POST" action="/logout">
  @csrf
  <button>ログアウト</button>
</form>

@if (count($loans) === 0)
  <p>いま借りている本はありません</p>
@else
  <table border="1">
    <tr><th>タイトル</th><th>返却期限</th><th></th></tr>
    @foreach ($loans as $loan)
      <tr>
        <td><a href="/books/{{ $loan->book->id }}">{{ $loan->book->title }}</a></td>
        <td>{{ $loan->due_on->format('Y-m-d') }}</td>
        <td>
          {{-- ボタンは、この貸出を書き換えてよい人（借りた本人）にだけ出す --}}
          @can('update', $loan)
          <form method="POST" action="/loans/{{ $loan->id }}/extend" style="display: inline">
            @csrf
            @method('PUT')
            <button>延長</button>
          </form>
          <form method="POST" action="/loans/{{ $loan->id }}/return" style="display: inline">
            @csrf
            @method('PUT')
            <button>返す</button>
          </form>
          @endcan
        </td>
      </tr>
    @endforeach
  </table>
@endif
