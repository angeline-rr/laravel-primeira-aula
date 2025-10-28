<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário Att</title>
</head>
<body>
    <h1>Alterar Aluno</h1>
    <form action="{{route('aluno.update', $aluno->id)}}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="nome" value="{{ $aluno->nome }}"></input><br>
        <br>
        <input type="text" name="curso" value="{{ $aluno->curso }}"></input><br>
        <br>
        <input type="text" name="ano" value="{{ $aluno->ano }}"></input><br>
        <br>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>