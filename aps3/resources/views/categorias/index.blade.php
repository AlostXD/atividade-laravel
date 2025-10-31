<!DOCTYPE html>
<html>
<head>
    <title>Categorias</title>
</head>
<body>
    <h1>Lista de Categorias</h1>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <ul>
        @foreach($categorias as $categoria)
            <li>{{ $categoria->nome }}</li>
        @endforeach
    </ul>

    <h2>Cadastrar Nova Categoria</h2>

    <form method="POST" action="/categorias">
        @csrf
        <label>Nome:</label>
        <input type="text" name="nome" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Categorias</title>
</head>
<body>
    <h1>Lista de Categorias</h1>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <ul>
        @foreach($categorias as $categoria)
            <li>{{ $categoria->nome }}</li>
        @endforeach
    </ul>

    <h2>Cadastrar Nova Categoria</h2>

    <form method="POST" action="/categorias">
        @csrf
        <label>Nome:</label>
        <input type="text" name="nome" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>
