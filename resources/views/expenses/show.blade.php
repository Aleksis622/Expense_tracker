<h1>Izdevums</h1>

<p>Datums: {{ $expense->date }}</p>
<p>Summa: {{ $expense->amount }} €</p>
<p>Kategorija: {{ $expense->category->name }}</p>
<p>Piezīmes: {{ $expense->notes }}</p>

<a href="{{ route('expenses.index') }}">Atpakaļ</a>