<p><a href="/books">蔵書一覧</a> ・ <a href="/genres">ジャンル一覧</a> ・ <a href="/on-loan">いま貸出中の本</a> ・ <a href="/loans">自分の貸出</a></p>

<h1>{{ $book->title }}</h1>

<p>{{ $book->author }}・{{ $book->published_year }}年・{{ $book->shelf }}の棚</p>

<p>ジャンル：
  @foreach ($book->genres as $genre)
    {{ $genre->name }}
  @endforeach
</p>

@if ($errors->any())
  <ul>
    @foreach ($errors->all() as $message)
      <li>{{ $message }}</li>
    @endforeach
  </ul>
@endif

@if ($onLoan)
  <p>状態：貸出中</p>
@else
  <p>状態：貸出可</p>
  @auth
    <form method="POST" action="/loans">
      @csrf
      <input type="hidden" name="book_id" value="{{ $book->id }}">
      <button>借りる</button>
    </form>
  @else
    <p><a href="/login">ログイン</a>すると借りられます</p>
  @endauth
@endif

<p><a href="/books">蔵書一覧に戻る</a></p>
