<h1>Jauns izdevums</h1>

<form method="POST" action="{{ route('expenses.store') }}">
    @csrf

    <input type="date" name="date">

    <input type="number" step="0.01" name="amount" placeholder="Summa">

    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <textarea name="notes" placeholder="Piezīmes"></textarea>

    <button type="submit">Saglabāt</button>
</form>