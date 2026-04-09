<h1>Rediģēt izdevumu</h1>

<form method="POST" action="{{ route('expenses.update', $expense) }}">
    @csrf
    @method('PUT')

    <input type="date" name="date" value="{{ $expense->date }}">

    <input type="number" step="0.01" name="amount" value="{{ $expense->amount }}">

    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ $expense->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <textarea name="notes">{{ $expense->notes }}</textarea>

    <button type="submit">Atjaunināt</button>
</form>