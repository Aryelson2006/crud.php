<?php

require_once "classes/Aluno.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $curso = $_POST["curso"];

    $aluno = new Aluno($nome, $email, $curso);

    if ($aluno->cadastrar()) {
        echo "Aluno cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar aluno.";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Aluno</title>
</head>

<body>

    <h1 id="ia">Cadastrar Aluno</h1>

    <form method="POST">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Curso:</label>
        <input type="text" name="curso" required>

        <br><br>

        <button type="submit">Cadastrar</button>

    </form>

</body>

</html>