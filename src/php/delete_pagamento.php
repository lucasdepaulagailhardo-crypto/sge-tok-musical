<?php

session_start();

include("conexao.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "
    DELETE FROM Pagamento
    WHERE ID_pagamento = ?
    ";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        $_SESSION['mensagem'] =
            "<p class='ok' id='erro_login'>Pagamento cancelado!</p>";
    } else {

        $_SESSION['mensagem'] =
            "<p class='error' id='erro_login'>Erro ao excluir pagamento.</p>";
    }
}

if ($_SESSION['tipo'] == 'ADM') {
    header("Location: ../pages/Adm/Lista_pagamento.php");
} else {
    header("Location: ../pages/Prof/Lista_pagamento.php");
}
exit();
