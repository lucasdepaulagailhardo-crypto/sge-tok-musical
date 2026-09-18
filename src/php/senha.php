<?php
// Muito desse arquivo foi inspirado em um vídeo do Youtube
session_start();

// Mensagens que aparecem de acordo com o erro de autenticação
$mensagem_erro = "";

if (isset($_SESSION['nao_autenticado'])) {
    $mensagem_erro = "Email inválido!";
    unset($_SESSION['nao_autenticado']);
}
else if (isset($_SESSION['nao_autenticado_hash_nulo'])) {
    $mensagem_erro = "Troca de senha foi inválidada!";
    unset($_SESSION['nao_autenticado_hash_nulo']);
}
else if (isset($_SESSION['nao_autenticado_hash_expiracao'])) {
    $mensagem_erro = "A senha não foi alterada porque após o prazo de expiração!";
    unset($_SESSION['nao_autenticado_hash_expiracao']);
}

$email_preenchido = "";
$campo_bloqueado = false;

if (isset($_SESSION['email'])) { 
    $email_preenchido = $_SESSION['email'];
    $campo_bloqueado = true;
}

if ($campo_bloqueado) {
    $titulo = "Alteração de Senha";
    $subtitulo = "Confirme seu email para receber o link de alteração";
    $topo = "Alteração de Senha";
} else {
    $titulo = "Recuperação de Senha";
    $subtitulo = "Preencha o campo de email abaixo para continuar";
    $topo = "Recuperação de Senha";
}

?>
<!-- Parte do Frontend da tela de Troca de senha -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($topo) ?></title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../styles/Login.css">

</head>

<body>


    <main class="container">
        <i class="bx bx-user wrapper"></i>
        <form action="esqueci_senha.php" method="POST">
            <h1><?= htmlspecialchars($titulo) ?></h1>
            <h5><?= htmlspecialchars($subtitulo) ?></h5>



            <div class="logo"> </div>
            <div class="input-box">

                <?php
                // Lugar onde as mensagens de erro aparacem
                if ($mensagem_erro !== "") { ?>
                    <p class='error' id='erro_login'><?= htmlspecialchars($mensagem_erro) ?></p>
                <?php } ?>

                <label class="labels" for="email"><b>Email</b></label>
                <input
                    placeholder="Digite seu email"
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($email_preenchido) ?>"
                    <?= $campo_bloqueado ? 'readonly' : '' ?>
                    required>
                <i class="bx bx-envelope"></i>
            </div>

            <button type="submit" class="login wrapper">Confirmar
                <i class="bx bx-log-in "></i>
            </button>

            <button type="button" class="exit wrapper" onclick="history.back()">
    Voltar
</button>


        </form>
    </main>
    <script src="../js/ocult.js"></script>
</body>

</html>