<?php
session_start();

include('conexao.php');

$id = $_GET['id'];

$sql = "UPDATE Aluno
        SET Status_aluno = 'INATIVO'
        WHERE ID_aluno = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);

if($stmt->execute()){

    $_SESSION['mensagem'] = "Aluno excluido com sucesso!";

}else{

    $_SESSION['mensagem'] = "Erro ao excluir aluno.";

}

header("Location: ../pages/Adm/Lista_alunos.php");
exit();

?>