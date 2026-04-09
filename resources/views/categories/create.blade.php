<h1>Jauna kategorija</h1>

<form method="POST" action="{{ route('categories.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Nosaukums">
    <input type="text" name="hex_color" placeholder="#000000">

    <button type="submit">Saglabāt</button>
</form>