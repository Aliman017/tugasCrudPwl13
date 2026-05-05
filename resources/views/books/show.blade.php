<h1>{{ $book->title }}</h1>
<p>Author: {{ $book->author }}</p>
<p>Tahun: {{ $book->year }}</p>
<p>Penerbit: {{ $book->publisher }}</p>
<p>Kota: {{ $book->city }}</p>

<img src="{{ asset('storage/' . $book->cover) }}" width="150">