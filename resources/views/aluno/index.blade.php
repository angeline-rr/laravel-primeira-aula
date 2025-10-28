<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Lista de alunos</h1>
    @foreach ($alunos as $item)
        <h2>{{$item->nome}} | {{$item->curso}} | {{$item->ano}}</h2>
    @endforeach
</body>
</html>