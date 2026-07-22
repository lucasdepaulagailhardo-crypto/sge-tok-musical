<?php
session_start();

include("conexao.php");

$id = $_GET['id'];


$sql = "SELECT ID_pagamento
        FROM Pagamento
        WHERE COD_aula = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $_SESSION['mensagem'] =
    "<p class='error' id='erro_login'>Esta aula possui pagamentos cadastrados e não pode ser excluída.</p>";

    header("Location: ../pages/Adm/Lista_aulas.php");
    exit();
}

$sql = "DELETE FROM Aula
        WHERE ID_aula = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['mensagem'] =
    "<p class='ok' id='erro_login'>Aula excluída com sucesso!</p>";

} else {

    $_SESSION['mensagem'] =
    "<p class='error' id='erro_login'>Erro ao excluir a aula.</p>";

}

header("Location: ../pages/Adm/Lista_aulas.php");
exit();
?>

