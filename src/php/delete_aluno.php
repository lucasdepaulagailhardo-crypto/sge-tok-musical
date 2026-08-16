<?php
session_start();

include('conexao.php');

$id = $_GET['id'];


$sql = "UPDATE Aluno
        SET Status_aluno = 'INATIVO'
        WHERE ID_aluno = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);

$alunoDesativado = $stmt->execute();



$sql = "
UPDATE Aula
SET Status_aula = 'INATIVO'
WHERE COD_aluno = ?
";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);

$aulasDesativadas = $stmt->execute();



if ($alunoDesativado && $aulasDesativadas) {

    $_SESSION['mensagem'] =
        "<p class='ok' id='erro_login'>Aluno desativado com sucesso!</p>";
} else {

    $_SESSION['mensagem'] =
        "<p class='error' id='erro_login'>Erro ao desativar aluno.</p>";
}


if ($_SESSION['tipo'] == 'ADM') {
    header("Location: ../pages/Adm/Lista_alunos.php");
} else {
    header("Location: ../pages/Prof/Lista_aluno_professor.php");
}
exit();
