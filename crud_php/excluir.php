<?php

require_once "classes/Aluno.php";

$id = $_GET["id"];

$aluno = new Aluno("", "", "");

if ($aluno->excluir($id)) {
    echo "Aluno excluído com sucesso!";
} else {
    echo "Erro ao excluir aluno.";
}

?>