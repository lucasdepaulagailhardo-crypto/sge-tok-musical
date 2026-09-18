<?php
session_start();

include("conexao.php");

$id = $_GET['id'];


$sql = "UPDATE Aula
        SET Status_aula = 'INATIVO'
        WHERE ID_aula = ?";


$stmt = $conexao->prepare($sql);

$stmt->bind_param("i", $id);


if ($stmt->execute()) {

    $_SESSION['mensagem'] =
        "<p class='ok' id='erro_login'>Aula desativada com sucesso!</p>";
} else {

    $_SESSION['mensagem'] =
        "<p class='error' id='erro_login'>Erro ao desativar a aula.</p>";
}


if ($_SESSION['tipo'] == 'ADM') {
    header("Location: ../pages/Adm/Lista_aulas.php");
} else {
    header("Location: ../pages/Prof/Lista_aulas.php");
}
exit();
