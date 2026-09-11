<?php
// Esse arquivo foi feito a partir de um vídeo do Youtube
session_start();

include('conexao.php');

// Lugar que pega os dados da tabela onde o Token está para alterar a senha
$token = $_POST["token"];
$token_hash = hash("sha256", $token);

$sql = "SELECT * FROM Professor
        WHERE token_hash = ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param("s", $token_hash);
$stmt->execute();

$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

// Verificações antes da senha trocar de fato
if ($usuario == null) {

    $_SESSION['nao_autenticado_hash_nulo'] = true;
    header("Location: senha.php");
    exit();
}

else if (strtotime($usuario["token_hash_expiracao"]) <= time()) {

    $_SESSION['nao_autenticado_hash_expiracao'] = true;
    header("Location: senha.php");
    exit();
}



else if ($_POST["senha"] !== $_POST["senha_confirmacao"]) {

    $_SESSION['nao_autenticado'] = true;
    header("Location: troca_senha.php?token=" . urlencode($token));
    exit();

} else {

$senha_hash = password_hash($_POST["senha"], PASSWORD_DEFAULT);

$sql = "UPDATE Professor
        SET Senha_professor = ?,
            token_hash = NULL,
            token_hash_expiracao = NULL
        WHERE ID_professor = ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param("ss", $senha_hash, $usuario["ID_professor"]);
$stmt->execute();
}

/* Verificando se o usuário vai voltar para tela de login (Caso tenha trocado pelo "esqueci minha senha") 
ou pro Dashboard do Adiministrador ou do Professor (Caso tenha sido trocado pelo "Alterar a senha") */ 
if (isset($_SESSION['tipo']) && $_SESSION['tipo'] == 'ADM') {
    $link_voltar = "../pages/Adm/Dashboard_adm.php";
    $texto_voltar = "Voltar ao início";
} else if (isset($_SESSION['tipo'])) {
    $link_voltar = "../pages/Prof/Dashboard_professor.php";
    $texto_voltar = "Voltar ao início";
} else {
    $link_voltar = "../pages/Adm/Login.php";
    $texto_voltar = "Voltar ao login";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processor Para Trocar a Senha</title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../styles/Login.css">

    <style>
        .container form {
            width: 100%;
        }
    </style>

</head>

<body>


    <main class="container">
        <i class="bx bx-user wrapper"></i>
        <form method="POST">
            <h1>Senha Atualizada!</h1>
             <div class="back-to-login">
            <a href="<?= htmlspecialchars($link_voltar) ?>"><?= htmlspecialchars($texto_voltar) ?></a>
        </div>

            <div class="logo"> </div>
            <div class="input-box">
            </div>
        </form>
    </main>
</body>
</html>