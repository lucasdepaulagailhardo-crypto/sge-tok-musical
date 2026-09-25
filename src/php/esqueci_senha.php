<?php
// Esse arquivo foi feito a partir de um vídeo do Youtube
session_start();

include('conexao.php');

// Se o professor estiver logado, usa o email da sessão 
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
} else {
    $email = $_POST["email"];
}

$sqlVerifica = "SELECT Email_professor FROM Professor WHERE Email_professor = ?";
$stmtVerifica = $conexao->prepare($sqlVerifica);
$stmtVerifica->bind_param("s", $email);
$stmtVerifica->execute();
$resultado = $stmtVerifica->get_result();
$professor = $resultado->fetch_assoc();

// Verifica se o email existe no banco de dados
if (!$professor) {

    $_SESSION['nao_autenticado'] = true;
    header("Location: senha.php");
    exit();
}

// Lugar onde o token para trocar a senha é gerado
$token = bin2hex(random_bytes(16));
$token_hash = hash("sha256", $token);
$expiracao = date("Y-m-d H:i:s", time() + 60 * 10);

$sql = "UPDATE Professor
        SET    token_hash = ?,
               token_hash_expiracao = ?
        WHERE  Email_professor = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("sss", $token_hash, $expiracao, $email);
$stmt->execute();

// Parte responsável por enviar o email de recuperação de senha
if ($conexao->affected_rows) {

    $mail = require __DIR__ . "/mailer.php";

    $mail->setFrom("josesabinoddd04@gmail.com");
    $mail->addAddress($email);
    $mail->Subject = "Recuperação de Senha";
    $mail->Body = <<<END

    Clique <a href="localhost/sge-tok-musical/src/php/troca_senha.php?token=$token">AQUI</a>
    para trocar sua senha

    END;

    try {

        $mail->send();

    } catch (Exception $e) {

        echo "Mensagem não pode ser enviada. Erro de Mailer: {$mail->ErrorInfo}";
    }
}
?>
<!-- Parte do Frontend onde aparece a mensagem para ir ao email trocar a senha -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esqueci Minha Senha</title>
    <link
        href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'
        rel='stylesheet'>
    <link rel="icon" type="image/png" href="../assets/images/LogoBranco.png">
    <link rel="stylesheet" href="../styles/Login.css">

</head>

<body>


    <main class="container">
        <i class="bx bx-user wrapper"></i>
        <form method="POST">
            <h1>Mensagem Enviada! Verifique seu Email! Você tem 10 Minutos para Alterar a Senha!</h1>

            <div class="logo"> </div>
            <div class="input-box">
            </div>
        </form>
    </main>
</body>
</html>