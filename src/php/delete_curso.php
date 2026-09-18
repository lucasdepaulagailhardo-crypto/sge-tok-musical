<?php
session_start();

include('conexao.php');

$id = $_GET['id'];

$sql = "UPDATE Curso
        SET Status_curso = 'INATIVO'
        WHERE ID_curso = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['mensagem'] = "Curso desativado com sucesso!";
} else {

    $_SESSION['mensagem'] = "Erro ao desativar curso.";
}

header("Location: ../pages/Adm/Lista_cursos.php");
exit();
