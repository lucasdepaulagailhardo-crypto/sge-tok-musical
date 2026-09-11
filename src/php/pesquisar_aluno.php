<?php

include('conexao.php');

header('Content-Type: application/json');

$nome = $_GET['nome'] ?? '';

$nome = trim($nome);

if ($nome === '') {
    echo json_encode([]);
    exit();
}

$sql = "
    SELECT ID_aluno, Nome_aluno
    FROM Aluno
    WHERE Status_aluno = 'ATIVO'
    AND Nome_aluno LIKE ?
    ORDER BY Nome_aluno
    LIMIT 10
";

$stmt = $conexao->prepare($sql);

$busca = "%" . $nome . "%";

$stmt->bind_param("s", $busca);

$stmt->execute();

$resultado = $stmt->get_result();

$alunos = [];

while ($aluno = $resultado->fetch_assoc()) {
    $alunos[] = $aluno;
}

echo json_encode($alunos);
