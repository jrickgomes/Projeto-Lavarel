<!DOCTYPE html>
<html>
<head>
    <title>Catálogo de Filmes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h1 class="mb-4">Catálogo de Filmes</h1>
    <div class="row">
        @foreach($filmes as $filme)
        <div class="col-md-4 mb-3">
            <div class="card p-3">
                <h4>{{ $filme->titulo }}</h4>
                <p>Diretor: {{ $filme->diretor }}</p>
                <p>Ano: {{ $filme->ano }}</p>
                <a href="/filmes/{{ $filme->id }}" class="btn btn-primary">Ver detalhes</a>
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>
