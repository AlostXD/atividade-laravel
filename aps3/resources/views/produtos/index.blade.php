<!DOCTYPE html>
<html>
<head>
    <title>Produtos</title>
</head>
<body>
    <h1>Lista de Produtos</h1>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <ul>
        @foreach($produtos as $produto)
            <li>{{ $produto->nome }} - R$ {{ number_format($produto->preco, 2, ',', '.') }}</li>
        @endforeach
    </ul>

    <h2>Cadastrar Novo Produto</h2>

    <form method="POST" action="/produtos">
        @csrf
        <label>Nome:</label>
        <input type="text" name="nome" required><br><br>

        <label>Preço:</label>
        <input type="number" step="0.01" name="preco" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>
