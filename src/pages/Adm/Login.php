<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">


    <title>Login Usuário</title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../../styles/Login.css">

</head>

<body>
<!--Essa tela foi inspirada e adaptada a partir de um vídeo do youtube -->

    <main class="container">
        <i class="bx bx-user wrapper"></i>
        <form action="../../php/painel.php" method="POST">
            <h1>Login do Usuário</h1>
            <h5>Acesse sua conta para continuar</h5>



            <div class="logo"> </div>
            <div class="input-box">

                <?php
                session_start();

                if (isset($_SESSION["usuario"])){
                session_destroy();
                }

                if (isset($_SESSION['nao_autenticado'])) {
                    echo "<p class='error' id='erro_login'>Email ou senha inválidos!</p>";
                    unset($_SESSION['nao_autenticado']);
                }
                ?>
                
                <label class="labels" for="email"><b>Email </b></label>
                <input placeholder="Digite seu email" type="email" id="email" name="email" required>
                <i class="bx bx-envelope"></i>
            </div>
            <div class="input-box">
                <label class="labels" for="senha"><b>Senha</b></label>
                <input placeholder="Digite sua senha" type="password" id="senha" name="senha" required>
                <i class="bx bx-lock-alt"></i>
                <i class="bx bx-hide toggle-senha" onclick="alternarSenha('senha', this)"></i>

            </div>
            <div class="remember-forgot">
                <a href="../../php/senha.php"> Esqueci a senha </a>
            </div>

            <button type="submit" class="login wrapper">Entrar
                <i class="bx bx-log-in "></i>
            </button>

        </form>
    </main>
    <!-- Script de recarragemnto de página (Adptado pelo ChatGPT) -->
    <script>
    window.addEventListener("pageshow", function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>

    <script src="../../js/ocult.js"></script>
    <script src="../../js/password.js"></script>
</body>

</html>