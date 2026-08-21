<?php
session_start();

include('conexao.php');

$sql = "SELECT Email_professor
        FROM   Professor";

$stmt = $conexao->prepare($sql);
$stmt->execute();
$retorno = $stmt->get_result();
$professor = $retorno->fetch_assoc();

$_SESSION['email'] = $professor['Email_professor'];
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
        <form action="../../php/esqueci_senha.php" method="POST">
            <h1>Recuperação de Senha</h1>
            <h5>Preencha o Campo de Email Abaixo para Continuar</h5>



            <div class="logo"> </div>
            <div class="input-box">

                <?php
                if (isset($_SESSION['email'])) {
                    echo "<p class='error' id='erro_login'>Email inválido!</p>";
                    unset($_SESSION['email']);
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