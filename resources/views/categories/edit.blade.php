<h1>Rediģēt kategoriju</h1>

<form method="POST" action="{{ route('categories.update', $category) }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $category->name }}">
    <input type="text" name="hex_color" value="{{ $category->hex_color }}">

    <button type="submit">Atjaunināt</button>
</form>