<?php

require_once "classes/Aluno.php";

$aluno = new Aluno("", "", "");

$alunos = $aluno->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Alunos</title>
</head>

<body>

    <h1 id="ia">Lista de Alunos</h1>

    <table border="1">

        <tr>
            <th>Ações</th>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Curso</th>
        </tr>

        <?php foreach ($alunos as $aluno) { ?>

            <tr>
                

                <td><?php echo $aluno["id"]; ?></td>

                <td><?php echo $aluno["nome"]; ?></td>

                <td><?php echo $aluno["email"]; ?></td>

                <td><?php echo $aluno["curso"]; ?></td>

                <td>
    <td>
    <a href="editar.php?id=<?php echo $aluno['id']; ?>">
        Editar
    </a>

    |

    <a 
    href="excluir.php?id=<?php echo $aluno['id']; ?>"
    onclick="return confirm('Tem certeza que deseja excluir este aluno?');"
>
    Excluir
</a>
    </a>
</td>
    </a>
</td>

            </tr>

        <?php } ?>

    </table>

</body>

</html>