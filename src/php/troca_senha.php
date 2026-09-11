<?php
// Esse arquivo foi feito a partir de um vídeo do Youtube
session_start();

include('conexao.php');

// Lugar onde o Token é pego e seleciona os dados do professor da tabela que ele foi gerado
$token = $_GET["token"];
$token_hash = hash("sha256", $token);

$sql = "SELECT * FROM Professor
        WHERE token_hash = ?";

$stmt = $conexao->prepare($sql);

$stmt->bind_param("s", $token_hash);
$stmt->execute();

$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

if ($usuario == null) {
    die("Token não encontrado");
}
?>
<!-- Parte do Frontend para efetuar a trocar a senha -->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Troca de Senha</title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../styles/Login.css">

</head>

<body>

    <main class="container">
        <i class="bx bx-user wrapper"></i>
        <form action="processo_trocar_senha.php" method="POST">
            <h1>Troca de Senha</h1>
            <h5>Preencha os Campos Para Mudar Sua Senha</h5>

            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

            <div class="logo"> </div>
            <div class="input-box">
                <?php
                // Lugar onde aparece o erro caso o campo da senha e da confirmação da senha sejam diferentes
                if (isset($_SESSION['nao_autenticado'])) {
                    echo "<p class='error' id='erro_login'>As senhas precisam ser iguais!</p>";
                    unset($_SESSION['nao_autenticado']);
                }
                ?>
                <label class="labels" for="senha"><b>Nova Senha</b></label>
                <input placeholder="Digite sua nova senha" type="password" id="senha" name="senha" required  required minlength="6">
                <i class="bx bx-lock-alt"></i>
                <i class="bx bx-hide toggle-senha" onclick="alternarSenha('senha', this)"></i>
            </div>
            <div class="input-box">

                <label class="labels" for="senha_confirmacao"><b>Confirmação de Senha</b></label>
                <input placeholder="Digite sua nova senha novamente" type="password" id="senha_confirmacao" name="senha_confirmacao" required  required minlength="6">
                <i class="bx bx-lock-alt"></i>
            </div>

            <button type="submit" class="login wrapper">Confirmar
                <i class="bx bx-log-in "></i>
            </button>

        </form>
    </main>
    <script src="../js/ocult.js"></script>
    <script src="../js/password.js"></script>
</body>

</html>