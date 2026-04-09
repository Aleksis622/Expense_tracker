<h1>Izdevumi</h1>

<a href="{{ route('expenses.create') }}">Pievienot izdevumu</a>

@foreach($expenses as $expense)
    <div style="margin-bottom:15px;">
        <p>
            {{ $expense->date }} - {{ $expense->amount }} €
            <br>
            Kategorija: {{ $expense->category->name }}
        </p>

        <a href="{{ route('expenses.show', $expense) }}">Skatīt</a>
        <a href="{{ route('expenses.edit', $expense) }}">Rediģēt</a>

        <form action="{{ route('expenses.destroy', $expense) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Dzēst</button>
        </form>
    </div>
@endforeach