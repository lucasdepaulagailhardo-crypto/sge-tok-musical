<?php
session_start();

include('conexao.php');

$token = $_POST["token"];
$token_hash = hash("sha256", $token);

$sql = "SELECT * FROM Professor
        WHERE token_hash = ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param("s", $token_hash);
$stmt->execute();

$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

if ($usuario == null) {

    $_SESSION['nao_autenticado_hash_nulo'] = true;
    header("Location: senha.php");
    exit();
}

if (strtotime($usuario["token_hash_expiracao"]) <= time()) {

    $_SESSION['nao_autenticado_hash_expiracao'] = true;
    header("Location: senha.php");
    exit();
}

echo "O Token é valido e não foi Expirado";

if ($_POST["senha"] !== $_POST["senha_confirmacao"]) {

    $_SESSION['nao_autenticado'] = true;
    header("Location: troca_senha.php");
    exit();
}

$senha_hash = password_hash($_POST["senha"], PASSWORD_DEFAULT);

$sql = "UPDATE Professor
        SET Senha_professor = ?,
            token_hash = NULL,
            token_hash_expiracao = NULL
        WHERE ID_professor = ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param("ss", $senha_hash, $usuario["ID_professor"]);
$stmt->execute();

echo "Senha Atualizada. Você Consegue Logar Agora.";
?>