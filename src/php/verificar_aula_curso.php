<?php

include('conexao.php');

$idCurso = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$temAulaAtiva = false;

if ($idCurso > 0) {

    $sql = "SELECT COUNT(*) AS total
            FROM Aula
            WHERE COD_curso = ?
            AND Status_aula = 'ATIVO'";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $idCurso);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $dados = $resultado->fetch_assoc();

    $temAulaAtiva = $dados['total'] > 0;
}

header('Content-Type: application/json');

echo json_encode([
    'temAulaAtiva' => $temAulaAtiva
]);