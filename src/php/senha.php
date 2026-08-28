<?php
session_start();
include('processo_trocar_senha.php');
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
                if (isset($_SESSION['nao_autenticado'])) {
                    echo "<p class='error' id='erro_login'>Email inválido!</p>";
                    unset($_SESSION['nao_autenticado']);
                }
                else if (isset($_SESSION['nao_autenticado_hash_nulo'])) {
                    echo "<p class='error' id='erro_login'>!</p>";
                    unset($_SESSION['nao_autenticado_hash_nulo']);
                }
                else if (isset($_SESSION['nao_autenticado_hash_expiracao'])) {
                    echo "<p class='error' id='erro_login'>A senha não foi alterada porque após o prazo de expiração!</p>";
                    unset($_SESSION['nao_autenticado_hash_expiracao']);
                }
                ?>

                <label class="labels" for="email"><b>Email</b></label>
                <input placeholder="Digite seu email" type="email" id="email" name="email" required>
                <i class="bx bx-envelope"></i>
            </div>

            <button type="submit" class="login wrapper">Confirmar
                <i class="bx bx-log-in "></i>
            </button>

        </form>
    </main>
</body>

</html>