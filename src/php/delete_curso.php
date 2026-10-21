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

    $_SESSION['mensagem'] = "<p class='ok' id='erro_login'> Curso desativado com sucesso! </p>";
} else {

    $_SESSION['mensagem'] = "<p class='error' id='erro_login'> Erro ao desativar curso. </p>";
}

header("Location: ../pages/Adm/Lista_cursos.php");
exit();
