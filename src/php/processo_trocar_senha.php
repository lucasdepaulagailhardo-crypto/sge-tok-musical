<?php
session_start();

include('conexao.php');

$token = $_POST["token"];
$token_hash = hash("sha256", $token);

$sql = "SELECT * FROM Professor
        WHERE token_hash = ?";

$stmt = $conexao -> prepare($sql);

$stmt -> bind_param("s", $token_hash);
$stmt -> execute();

$resultado = $stmt -> get_result();
$usuario = $resultado -> fetch_assoc();

if ($usuario == null){
    die("token não encontrado");
}

if (strtotime($usuario["token_hash_expiracao"]) <= time()){
    die("token foi Expirado");
}

echo "O Token é valido e não foi Expirado";

if ($_POST["senha"] !== $_POST["senha_confirmacao"]) {
    die("As Senhas Prencisam ser iguais");
}

$senha_hash = password_hash($_POST["senha"], PASSWORD_DEFAULT);

$sql = "UPDATE Professor
        SET Senha_professor = ?,
            token_hash = NULL,
            token_hash_expiracao = NULL
        WHERE ID_professor = ?";

$stmt = $conexao -> prepare($sql);

$stmt -> bind_param("ss", $senha_hash, $usuario["ID_professor"]);
$stmt -> execute();

echo "Senha Atualizada. Você Consegue Logar Agora.";
?>