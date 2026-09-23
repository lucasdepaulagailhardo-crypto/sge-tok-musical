<?php
session_start();

include('conexao.php');

$id = $_GET['id'];

$sql = "UPDATE Professor 
        SET Status_professor = 'INATIVO'
        WHERE ID_professor = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);

$professorDesativado = $stmt->execute();

$sql = "
UPDATE Aula
SET Status_aula = 'INATIVO'
WHERE COD_professor = ?
";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);

$aulasDesativadas = $stmt->execute();



if ($professorDesativado && $aulasDesativadas) {

    $_SESSION['mensagem'] = "Professor desativado com sucesso!";
} else {

    $_SESSION['mensagem'] = "Erro ao desativar o professor.";
}






header("Location: ../pages/Adm/Lista_professores.php");
exit();
