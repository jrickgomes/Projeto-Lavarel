<!DOCTYPE html>
<html>
<head>
    <title>{{ $filme->titulo }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h1>{{ $filme->titulo }}</h_id>
    <p><strong>Diretor:</strong> {{ $filme->diretor }}</p>
    <p><strong>Ano:</strong> {{ $filme->ano }}</p>
    <p><strong>Gênero:</strong> {{ $filme->genero }}</p>
    <p><strong>Classificação:</strong> {{ $filme->classificacao }}</p>
    <a href="/filmes" class="btn btn-secondary">Voltar</a>
</body>
</html>
