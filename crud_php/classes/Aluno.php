<?php

require_once __DIR__ . "/../config/Database.php";

class Aluno
{
    private $id;
    private $nome;
    private $email;
    private $curso;

    private $conn;

    public function __construct($nome, $email, $curso)
    {
        $this->nome = $nome;
        $this->email = $email;
        $this->curso = $curso;

        $database = new Database();
        $this->conn = $database->conectar();
    }
public function cadastrar()
{
    $sql = "INSERT INTO alunos (nome, email, curso)
            VALUES (:nome, :email, :curso)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bindParam(":nome", $this->nome);
    $stmt->bindParam(":email", $this->email);
    $stmt->bindParam(":curso", $this->curso);

    return $stmt->execute();
}
public function listar()
{
    $sql = "SELECT * FROM alunos";

    $stmt = $this->conn->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function editar($id)
{
    $sql = "UPDATE alunos 
            SET nome = :nome, email = :email, curso = :curso
            WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    $stmt->bindParam(":nome", $this->nome);
    $stmt->bindParam(":email", $this->email);
    $stmt->bindParam(":curso", $this->curso);
    $stmt->bindParam(":id", $id);

    return $stmt->execute();
}
public function buscarPorId($id)
{
    $sql = "SELECT * FROM alunos WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    $stmt->bindParam(":id", $id);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
public function excluir($id)
{
    $sql = "DELETE FROM alunos WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    $stmt->bindParam(":id", $id);

    return $stmt->execute();
}
 }