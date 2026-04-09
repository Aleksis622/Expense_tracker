<h1>{{ $category->name }}</h1>

<p>Krāsa: {{ $category->hex_color }}</p>

<h3>Izdevumi:</h3>

<ul>
    @foreach($category->expenses as $expense)
        <li>
            {{ $expense->date }} - {{ $expense->amount }} €
        </li>
    @endforeach
</ul>

<a href="{{ route('categories.index') }}">Atpakaļ</a>