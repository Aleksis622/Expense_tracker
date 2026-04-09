<h1>Kategorijas</h1>

<a href="{{ route('categories.create') }}">Pievienot kategoriju</a>

@foreach($categories as $category)
    <div style="margin-bottom:20px;">
        <h2 style="color: {{ $category->hex_color }}">
            {{ $category->name }}
        </h2>

        <a href="{{ route('categories.show', $category) }}">Skatīt</a>
        <a href="{{ route('categories.edit', $category) }}">Rediģēt</a>

        <form action="{{ route('categories.destroy', $category) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Dzēst</button>
        </form>

        <h4>Izdevumi:</h4>
        <ul>
            @foreach($category->expenses as $expense)
                <li>
                    {{ $expense->date }} - {{ $expense->amount }} €
                </li>
            @endforeach
        </ul>
    </div>
@endforeach