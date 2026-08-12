<?php
session_start();

include('conexao.php');

$email = $_POST["email"];
$token = bin2hex(random_bytes(16));
$token_hash = hash("sha256", $token);

$expiracao = date("Y-m-d H:i:s", time() + 60 * 30);

$sql = "UPDATE Professor
        SET token_hash = ?,
            token_hash_expiracao = ?
        WHERE  Email_professor = ?";

$stmt = $conexao -> prepare($sql);

$stmt -> bind_param("sss", $token_hash, $expiracao, $email);
$stmt -> execute();

if ($conexao -> affected_rows) {

    $mail = require __DIR__ . "/mailer.php";

    $mail -> setFrom("TokMusical@gmail.com");
    $mail -> addAddress($email);
    $mail -> Assunto = "Recuperação de Senha";
    $mail -> Body = <<<END

    Clique <a href="localhost/sge-tok-musical/src/php/troca_senha.php?token=$token">AQUI</a>
    para trocar sua senha

    END;

    try {

    $mail -> send();

    } catch (Exception $e) {

    echo "Mensagem não pode ser enviada. Erro de Mailer: {$mail -> ErrorInfo}";

    }
}

else echo "Mensagem Enviada, Cheque a sua inbox.";
?>