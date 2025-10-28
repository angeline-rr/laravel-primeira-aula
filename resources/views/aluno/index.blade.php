<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Lista de alunos</h1>
    <h2><a href="{{route('aluno.create')}}"> Novo Aluno</a></h2>
    @foreach ($alunos as $item) 
        <h2>{{$item->nome}} | {{$item->curso}} | {{$item->ano}} <a href="{{route('aluno.edit', $item->id)}}"> Alterar</a>
        <form action="{{route('aluno.destroy', $item->id)}}" method='POST' style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Remover</button>
        </form>
    </h2>
    @endforeach
</body>
</html>