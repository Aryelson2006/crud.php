<?php

require_once "classes/Aluno.php";

$id = $_GET["id"];

$alunoObj = new Aluno("", "", "");

$aluno = $alunoObj->buscarPorId($id);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $curso = $_POST["curso"];

    $alunoObj = new Aluno($nome, $email, $curso);

    if ($alunoObj->editar($id)) {
        echo "Aluno atualizado com sucesso!";
    } else {
        echo "Erro ao atualizar aluno.";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Aluno</title>
</head>

<body>

    <h1 id="ia">Editar Aluno</h1>

    <form method="POST">

        <label>Nome:</label>
        <input 
            type="text" 
            name="nome" 
            value="<?php echo $aluno['nome']; ?>" 
            required
        >

        <br><br>

        <label>Email:</label>
        <input 
            type="email" 
            name="email" 
            value="<?php echo $aluno['email']; ?>" 
            required
        >

        <br><br>

        <label>Curso:</label>
        <input 
            type="text" 
            name="curso" 
            value="<?php echo $aluno['curso']; ?>" 
            required
        >

        <br><br>

        <button type="submit">Salvar Alterações</button>

    </form>

</body>

</html>