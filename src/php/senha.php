<?php
session_start();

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
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperação de Senha</title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../styles/Login.css">

</head>

<body>


    <main class="container">
        <i class="bx bx-user wrapper"></i>
        <form action="esqueci_senha.php" method="POST">
            <h1>Recuperação de Senha</h1>
            <h5>Preencha o Campo de Email Abaixo para Continuar</h5>



            <div class="logo"> </div>
            <div class="input-box">

                <?php
                if ($mensagem_erro !== "") { ?>
                    <p class='error' id='erro_login'><?= htmlspecialchars($mensagem_erro) ?></p>
                <?php } ?>

                <label class="labels" for="email"><b>Email</b></label>
                <input placeholder="Digite seu email" type="email" id="email" name="email" required>
                <i class="bx bx-envelope"></i>
            </div>

            <button type="submit" class="login wrapper">Confirmar
                <i class="bx bx-log-in "></i>
            </button>

        </form>
    </main>
    <script src="../js/ocult.js"></script>
</body>

</html>