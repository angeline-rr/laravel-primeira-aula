<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
</head>
<body>
    <h1>Cadastro de Alunos</h1>
    <form action="{{route('aluno.store')}}" method="POST">
        @csrf
        <input type="text" name="nome" placeholder="Nome"></input><br>
        <br>
        <input type="text" name="curso" placeholder="Curso"></input><br>
        <br>
        <input type="text" name="ano" placeholder="Ano"></input><br>
        <br>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>